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

$all_users = objectToArray($users);
$oos_data = $oos_data[0];


$level_1_analysts = explode(",", $oos_data->level_1_analyst);
$level_2_analysts = explode(",", $oos_data->level_2_analyst);
$level_3_analysts = explode(",", $oos_data->level_3_analyst);
$level_1_analyst_print = "";
$level_2_analyst_print = "";
$level_3_analyst_print = "";
$created_by = "";
$created_at = "";
$level_1_reviewd_by = "";
$level_2_reviewd_by = "";
$level_3_reviewd_by = "";

$level_1_approved_by = "";
$level_2_approved_by = "";
$level_3_approved_by = "";

$created_at = date('d-M-Y H:i:s', strtotime($oos_data->created_at));
$created_at_ori = $oos_data->created_at;


$level_1_reviewd_at = $oos_data->level_1_reviewed_at;
$level_2_reviewd_at = $oos_data->level_2_reviewed_at;
$level_3_reviewd_at = $oos_data->level_3_reviewed_at;

$level_1_approved_at = $oos_data->level_1_approved_at;
$level_2_approved_at = $oos_data->level_2_approved_at;
$level_3_approved_at = $oos_data->level_3_approved_at;


if ($oos_data->created_at != '0000-00-00 00:00:00') {
    $oos_data->created_at = date('d-M-Y H:i:s', strtotime($oos_data->created_at));
}
if ($oos_data->created_at != '1970-01-01 00:00:00') {
    $oos_data->created_at = '';
}
if ($oos_data->level_1_reviewed_at != '0000-00-00 00:00:00') {
    $oos_data->level_1_reviewed_at = date('d-M-Y H:i:s', strtotime($oos_data->level_1_reviewed_at));
}
if ($oos_data->level_1_reviewed_at != '1970-01-01 00:00:00') {
    $oos_data->created_at = '';
}
if ($oos_data->level_2_reviewed_at != '0000-00-00 00:00:00') {
    $oos_data->level_2_reviewed_at = date('d-M-Y H:i:s', strtotime($oos_data->level_2_reviewed_at));
}
if ($oos_data->level_2_reviewed_at != '1970-01-01 00:00:00') {
    $oos_data->created_at = '';
}
if ($oos_data->level_3_reviewed_at != '0000-00-00 00:00:00') {
    $oos_data->level_3_reviewed_at = date('d-M-Y H:i:s', strtotime($oos_data->level_3_reviewed_at));
}
if ($oos_data->level_3_reviewed_at != '1970-01-01 00:00:00') {
    $oos_data->created_at = '';
}

if ($oos_data->level_1_approved_at != '0000-00-00 00:00:00') {
    $oos_data->level_1_approved_at = date('d-M-Y H:i:s', strtotime($oos_data->level_1_approved_at));
}
if ($oos_data->level_1_approved_at != '1970-01-01 00:00:00') {
    $oos_data->created_at = '';
}

if ($oos_data->level_2_approved_at != '0000-00-00 00:00:00') {
    $oos_data->level_2_approved_at = date('d-M-Y H:i:s', strtotime($oos_data->level_2_approved_at));
}
if ($oos_data->level_2_approved_at != '1970-01-01 00:00:00') {
    $oos_data->created_at = '';
}

if ($oos_data->level_3_approved_at != '0000-00-00 00:00:00') {
    $oos_data->level_3_approved_at = date('d-M-Y H:i:s', strtotime($oos_data->level_3_approved_at));
}
if ($oos_data->level_3_approved_at != '1970-01-01 00:00:00') {
    $oos_data->created_at = '';
}

foreach ($users as $u) {


    if (in_array($u->id, $level_1_analysts)) {

        $this->db->select('*');
        $this->db->from('old_user_job_title');

        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', $level_1_reviewd_at);
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $level_1_analyst_print .= $userData->username . " - " . $userData->designation . ", ";
        } else {
            $level_1_analyst_print .= $u->username . " - " . $u->job_title . ", ";
        }
    }
    if (in_array($u->id, $level_2_analysts)) {

        $this->db->select('*');
        $this->db->from('old_user_job_title');

        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', $level_2_reviewd_at);
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $level_2_analyst_print .= $userData->username . " - " . $userData->designation . ", ";
        } else {
            $level_2_analyst_print .= $u->username . " - " . $u->job_title . ", ";
        }
    }
    if (in_array($u->id, $level_3_analysts)) {

        $this->db->select('*');
        $this->db->from('old_user_job_title');

        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', $level_3_reviewd_at);
        $this->db->order_by('change_date', 'DESC');
        $userData = $this->db->get()->row();
        if ($userData) {
            $level_3_analyst_print .= $userData->username . " - " . $userData->designation . ", ";
        } else {
            $level_3_analyst_print .= $u->username . " - " . $u->job_title . ", ";
        }
    }

    if ($u->id == $oos_data->created_by) {

        $this->db->select('*');
        $this->db->from('old_user_job_title');

        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', $created_at_ori);
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $created_by = $userData->username . " - " . $userData->designation;
        } else {
            $created_by = $u->username . " - " . $u->job_title;
        }
    }
    if ($u->id == $oos_data->level_1_reviewed_by) {
        $this->db->select('*');
        $this->db->from('old_user_job_title');

        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', $level_1_reviewd_at);
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $level_1_reviewd_by = $userData->username . " - " . $userData->designation;
        } else {
            $level_1_reviewd_by = $u->username . " - " . $u->job_title;
        }
    }
    if ($u->id == $oos_data->level_2_reviewed_by) {

        $this->db->select('*');
        $this->db->from('old_user_job_title');

        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', $level_2_reviewd_at);
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $level_2_reviewd_by = $userData->username . " - " . $userData->designation;
        } else {
            $level_2_reviewd_by = $u->username . " - " . $u->job_title;
        }
    }
    if ($u->id == $oos_data->level_3_reviewed_by) {

        $this->db->select('*');
        $this->db->from('old_user_job_title');

        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', $level_3_reviewd_at);
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $level_3_reviewd_by = $userData->username . " - " . $userData->designation;
        } else {

            $level_3_reviewd_by = $u->username . " - " . $u->job_title;
        }
    }

    if ($u->id == $oos_data->level_1_approved_by) {

        $this->db->select('*');
        $this->db->from('old_user_job_title');

        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', $level_1_approved_at);
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $level_1_approved_by = $userData->username . " - " . $userData->designation;
        } else {
            $level_1_approved_by = $u->username . " - " . $u->job_title;
        }
    }
    if ($u->id == $oos_data->level_2_approved_by) {
        $this->db->select('*');
        $this->db->from('old_user_job_title');

        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', $level_2_approved_at);
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $level_2_approved_by = $userData->username . " - " . $userData->designation;
        } else {
            $level_2_approved_by = $u->username . " - " . $u->job_title;
        }
    }
    if ($u->id == $oos_data->level_3_approved_by) {

        $this->db->select('*');
        $this->db->from('old_user_job_title');

        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', $level_3_approved_at);
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $level_3_approved_by = $userData->username . " - " . $userData->designation;
        } else {

            $level_3_approved_by = $u->username . " - " . $u->job_title;
        }
    }
}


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

        td, th {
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

        .data_tables > table > tbody > tr, .data_tables > table {
            page-break-inside: auto !important;
            page-break-before: auto;
            page-break-after: always;
        }
        .detailTable table{
            max-width: 750px;
            width: 750px;
            min-width: 750px;
        }
    </style>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <script>

        $(function () {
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

    <table style="width:99%;">

        <tr>
            <td colspan="2" style="width:80%;vertical-align: middle;">
                <div style="font-size:18px;font-weight:bold;text-align: center;"><?php echo $this->session->userdata('company_name'); ?></div>
            </td>
            <td style="width:20%;">
                <div style="font-size:18px;font-weight:bold;margin-left:15px;margin-top:5px;margin-bottom:5px;"><img
                            width="140px" src="<?php echo base_url('/images/logo_arc_pdf.jpg'); ?>"/></div>
            </td>

        </tr>
        <tr>
            <td colspan="3" style="text-align: center;">
                OOS Investigation ID #: <?php echo $oos_data->reference_no; ?>
            </td>
        </tr>
    </table>
</div>
<table style="width:100%; font-size: 13px;">

    <tr>
        <td style="text-align: left; padding-left: 5px; width: 20%;">
            Product ID <br/>
        </td>
        <td style="text-align: left; padding-left: 5px;  width: 50%;">
            <?php
            $product_ids = str_replace(",", ", ", $oos_data->testing_ref_no);
            echo $product_ids;
            //                    echo $oos_data->testing_ref_no;
            ?>
        </td>
        <td rowspan="2" style="text-align: center; padding-left: 5px;width: 30%;">
            OOS Investigation Initiation Date: <br/>
            <?php echo date('d-M-Y', strtotime($oos_data->discoverd_on)); ?>
        </td>
    </tr>
    <tr>
        <td style="text-align: left; padding-left: 5px;">
            Product Name <br/>
        </td>
        <td style="text-align: left; padding-left: 5px;padding-right: 5px;">
            <?php
            $product_name = str_replace(",", ", ", $product_name);
            echo $product_name;
            ?>
        </td>
    </tr>
    <tr>
        <td style="text-align: left; padding-left: 5px;">
            Batch No. <br/>
        </td>
        <td style="text-align: left; padding-left: 5px;padding-right: 5px;">
            <?php echo $batch_no; ?>
        </td>
        <td rowspan="2" style="text-align: center; padding-left: 5px;">
            Incident Date and Time: <br/>
            <?php
            $occured_on = $oos_data->occured_on;
            $occured_on = date('d-M-Y - H:i', strtotime($occured_on));
            echo $occured_on;
            ?>
        </td>
    </tr>
    <tr>
        <td style="text-align: left; padding-left: 5px;">
            Expiry Date <br/>
        </td>
        <td style="text-align: left; padding-left: 5px;">
            <?php
            $expiry_date = str_replace(",", ", ", $expiry_date);
            echo $expiry_date;
            ?>
        </td>
    </tr>
    <tr>
        <td style="text-align: left; padding-left: 5px;">
            Equipment affected. <br/>
            (Equipment ID)
        </td>
        <td colspan="2" style="text-align: left; padding-left: 5px;">
            <?php
            $ref_onos = str_replace(",", ", ", $oos_data->maintainence_ref_no);
            echo $ref_onos;
            ?> <br/>
            <?php
            $equipment_details = str_replace(",", ", ", $equipment_details);
            echo $equipment_details;
            ?>
        </td>
    </tr>
    <tr>
        <td style="text-align: left; padding-left: 5px;">
            System(s) / Process affected.
        </td>
        <td colspan="2" style="text-align: left; padding-left: 5px;">
            <?php echo $oos_data->impact; ?>
        </td>
    </tr>
</table>
<table style="width:100%; font-size: 12px;">

    <tr>
        <td colspan="3" style="text-align: center;">
            <b> Phase Ia Investigation (Stage 1) </b>
        </td>
    </tr>

    <tr class="">
        <td colspan="3" style="">
            <label style="text-align: left; padding-left: 5px;">
                <b> Details of OOS </b>
            </label>
            <?php
            $oos_details = $oos_data->details;
            ?>
            <div class="text-div detailTable" style="word-break: break-all;"> <?php echo $oos_details; ?> <br clear="all"/></div>
        </td>
    </tr>
    <tr>
        <td colspan="1" style="text-align: left; ">
            <label style="text-align: left; padding-left: 5px;">
                <b> Does this OOS affect QP release of products </b>
            </label>
        </td>
        <td colspan="2" style="text-align: left; padding-left: 5px; width: 65%;">
            <div class="text-div">
                <i>If Yes, please ensure that the relevant QP is informed accordingly via</i>
                <br/>
                <?php
                $checked = "";
                if ($oos_data->client_notify_by_email == 1) {
                    $checked = "checked=''";
                }
                if ($oos_data->client_notify_email_date == '0000-00-00 00:00:00' || $oos_data->client_notify_email_date == '1970-01-01 00:00:00' || $oos_data->client_notify_email_date == '1970-01-01 01:00:00') {
                    $oos_data->client_notify_email_date = "";
                } else {
                    $oos_data->client_notify_email_date = date('d-M-Y - H:i', strtotime($oos_data->client_notify_email_date));
                }
                ?>
                <input <?php echo $checked; ?> type="checkbox" value="1" id="client_notify_by_email"
                                               name="client_notify_by_email" style="margin-top:5px;">
                <label>
                    : By Email
                </label>
                <label style="margin-left: 50px; margin-top: -2px;">
                    Date and Time:
                    <?php echo $oos_data->client_notify_email_date; ?>
                </label>
                <br/>
                <?php
                $checked = '';
                if ($oos_data->client_notify_phone == 1) {
                    $checked = "checked=''";
                }
                if ($oos_data->client_notify_phone_date == '0000-00-00 00:00:00' || $oos_data->client_notify_phone_date == '1970-01-01 00:00:00' || $oos_data->client_notify_phone_date == '1970-01-01 01:00:00') {
                    $oos_data->client_notify_phone_date = "";
                } else {
                    $oos_data->client_notify_phone_date = date('d-M-Y - H:i', strtotime($oos_data->client_notify_phone_date));
                }
                ?>
                <input <?php echo $checked; ?> type="checkbox" value="1" id="client_notify_phone"
                                               name="client_notify_phone" style="margin-top:5px;">
                <label>
                    : By Phone
                </label>
                <label style="margin-left: 50px; margin-top: -2px;">
                    Date and Time:
                    <?php echo $oos_data->client_notify_phone_date; ?>
                </label>
                <br/>


            </div>
        </td>
    </tr>
    <tr>
        <td colspan="3" style="text-align: left; ">
            <label style="text-align: left; padding-left: 5px;">
                <b> Initial failure Possibility (Obvious lab Error) </b>
            </label>
        </td>
    </tr>
</table>

<table style="width:100%; font-size: 12px;">
    <tr>
        <th style="width:0%;padding: 5px;text-align: left;">Sr. No.</th>
        <th style="width:20%;padding: 5px;text-align: center;">Possible Area <br/> (Not Limited)</th>
        <th style="width:80%;padding: 5px;text-align: center;">Observation</th>

    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">1.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">Calculation</td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div">
                <?php echo $oos_data->l1_calculation; ?></div>
            <br/>
        </td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">2.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">Power failure</td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div"><?php echo $oos_data->l1_power_fail; ?></div>
            <br/></td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">3.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">Instrument failure</td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div"><?php echo $oos_data->l1_instrument_fail; ?></div>
            <br/></td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">4.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">Incorrect Instrument Parameters</td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div"><?php echo $oos_data->l1_incorrect_instrument; ?></div>
            <br/></td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">5.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">Testing Errors</td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div"><?php echo $oos_data->l1_testing_error; ?></div>
            <br/></td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">6.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">Others</td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div"><?php echo $oos_data->l1_other; ?></div>
            <br/></td>
    </tr>
    <tr>
        <td colspan="3" style="">
            <label style="text-align: left; padding-left: 5px;">
                <b> Summery of the investigation </b>
            </label>
            <div class="text-div">
                <br/><?php echo preg_replace("/width:[0-9]+[a-z]{2};?/i", '', $oos_data->level_1_description); ?> <br
                        clear="all"/></div>
        </td>
    </tr>

    <tr>
        <td colspan="3" style="">
            <br/>
            <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;vertical-align: top;">
                <b> Analyzed By: </b>
            </label>
            <label style="text-align: left; padding-left: 5px;display: inline-block;width: 85%;">
                <?php echo $level_1_analyst_print; ?>
            </label>
            <br/>
            <br/>
        </td>
    </tr>
    <tr>
        <td colspan="3" style="">
            <br/>
            <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                <b> Created By: </b>
            </label>
            <label style="text-align: left; padding-left: 5px;display: inline-block;">
                <?php echo $created_by; ?>
            </label>
            <br/>
            <br/>
            <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                <b> Date: </b>
            </label>
            <label style="text-align: left; padding-left: 5px;display: inline-block;">
                <?php echo $created_at; ?>
            </label>
            <br/>
            <br/>
        </td>
    </tr>
    <tr>
        <td colspan="3" style="">
            <br/>
            <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                <b> Reviewed By: </b>
            </label>
            <label style="text-align: left; padding-left: 5px;display: inline-block;">
                <?php echo $level_1_reviewd_by; ?>
            </label>
            <br/>
            <br/>
            <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                <b> Date: </b>
            </label>
            <label style="text-align: left; padding-left: 5px;display: inline-block;">
                <?php echo $oos_data->level_1_reviewed_at; ?>
            </label>
            <br/>
            <br/>
        </td>
    </tr>
    <tr>
        <td colspan="3" style="">
            <br/>
            <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                <b> Approved By: </b>
            </label>
            <label style="text-align: left; padding-left: 5px;display: inline-block;">
                <?php echo $level_1_approved_by; ?>
            </label>
            <br/>
            <br/>
            <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                <b> Date: </b>
            </label>
            <label style="text-align: left; padding-left: 5px;display: inline-block;">
                <?php echo $oos_data->level_1_approved_at; ?>
            </label>
            <br/>
            <br/>
        </td>
    </tr>
    <tr>
        <td colspan="3" style="">
            <br/>
            <label style="text-align: left; padding-left: 5px;">
                <b> FOR CLIENT QA/QP USE ONLY </b>
            </label>
            <br/>
            <br/>
            <label style="text-align: left; padding-left: 5px;">
                <b> Client Ref.#: </b>
            </label>
            <br/>
            <br/>
            <label style="text-align: left; padding-left: 12px;">
                <?php echo " " . $oos_data->approval_description; ?>
                <br/>
                <br/>
                <br/>
                <br/>
                <br/>
                <label style="padding-left: 12px;">Name and Title</label>
                <br/><label style="padding-left: 12px;">(Signature)</label>
            </label>
            <br/>
            <br/>
        </td>
    </tr>
    <tr>
        <td colspan="3">
            <?php
            $checked1 = "checked='checked'";
            $checked2 = "";
            $style = "display:none;";
            if ($oos_data->level_2_required == 1) {
                $checked2 = "checked='checked'";
                $checked1 = "";
                $style = "";
            }
            ?>
            <label for="level_2_required">Is Further Investigation required? </label>
            <input style="margin-top:5px;" type="checkbox" name="level_2_required" id="level_2_required"
                   value="0" <?php echo $checked1; ?>/><label style="margin-left: 5px; margin-top: -2px;"> No </label>
            <input style="margin-top:5px;" type="checkbox" name="level_2_required" id="level_2_required"
                   value="1" <?php echo $checked2; ?> /><label style="margin-left: 5px; margin-top: -2px;"> Yes </label>
        </td>
    </tr>
</table>

<table style="width:100%; font-size: 12px;  <?php echo $style; ?> ">
    <tr>
        <td colspan="3" style="text-align: center;">
            <div><b> Phase Ib Investigation </b></div>
        </td>
    </tr>
    <tr>
        <td colspan="3">
            <div style="text-align: left; padding-left: 5px;">
                <label>
                    <b> Failure Possibility (Not Limited) </b>
                </label>
            </div>
        </td>

    </tr>
    <tr>
        <th style="width:0%;padding: 5px;text-align: center;">Sr. No.</th>
        <th style="width:20%;padding: 5px;text-align: center;">Parameters</th>
        <th style="width:80%;padding: 5px;text-align: center;">Observation</th>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">1.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">Checked Condition of Solutions</td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div">
                <?php echo $oos_data->l2_condition_sample; ?></div>
            <br/>
        </td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">2.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">Check instrument calibration,operation and
            malfunction.
        </td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div">
                <?php echo $oos_data->l2_instrument_calibration; ?></div>
            <br/>
        </td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">3.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">Reagent used for analysis</td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div">
                <?php echo $oos_data->l2_reagent_used; ?></div>
            <br/>
        </td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">4.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">Volumetric standard solution</td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div">
                <?php echo $oos_data->l2_volume_solution; ?></div>
            <br/>
        </td>
    </tr>

    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">5.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">Check for dilution and dilution techniques,
            calculation, weighting tier values and readings
        </td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div">
                <?php echo $oos_data->l2_check_dilution; ?></div>
            <br/>
        </td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">6.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">Working standard check</td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div">
                <?php echo $oos_data->l2_working_standard_check; ?></div>
            <br/>
        </td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">7.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">Chromatograms/spectrums/TLC plates checked
        </td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div">
                <?php echo $oos_data->l2_cst_plate_checked; ?></div>
            <br/>
        </td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">8.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">Glassware checked for its accuracy and
            calibration
        </td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div">
                <?php echo $oos_data->l2_glassware_checked; ?></div>
            <br/>
        </td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">9.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">System stability checks(HPLC/GC)</td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div">
                <?php echo $oos_data->l2_hplc_check; ?></div>
            <br/>
        </td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">10.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">Checked for method of analysis followed</td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div">
                <?php echo $oos_data->l2_mothod_of_analysis; ?></div>
            <br/>
        </td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">11.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">For Assay Failure</td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div">
                <?php echo $oos_data->l2_assay_failure; ?></div>
            <br/>
        </td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">12.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">For dissolution Failure</td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div">
                <?php echo $oos_data->l2_dissilution_failure; ?></div>
            <br/>
        </td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">13.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">For RS/Impurity Failure</td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div">
                <?php echo $oos_data->l2_rs_impurity_failure; ?></div>
            <br/>
        </td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">14.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">The analyst is trained on the method</td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div">
                <?php echo $oos_data->l2_analyst_trained; ?></div>
            <br/>
        </td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">15.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">Any concern with environmental
            temperature/humidity within the area whilst the test was conducted.
        </td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div">
                <?php echo $oos_data->l2_concern_conduct; ?></div>
            <br/>
        </td>
    </tr>
    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">16.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">Any Previous Issues?</td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div">
                <?php echo $oos_data->l2_previous_issue; ?></div>
            <br/>
        </td>
    </tr>

    <tr>
        <td style="width:0%;text-align: left; padding-left: 5px;">17.</td>
        <td style="text-align: left; padding-left: 5px;font-weight: 500;">Other</td>
        <td style="text-align: left; padding-left: 5px;">
            <div class="text-div">
                <?php echo $oos_data->l2_other_1; ?></div>
            <br/>
        </td>
    </tr>
    <tr>
        <td colspan="3" style="">
            <label style="text-align: left; padding-left: 5px;">
                <b> Summery of the investigation </b>
            </label>
            <div class="text-div">
                <br/><?php echo preg_replace("/width:[0-9]+[a-z]{2};?/i", '', $oos_data->level_2_description); ?> <br/>
            </div>
        </td>
    </tr>
    <tr>
        <td colspan="3" style="">
            <br/>
            <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;vertical-align: top;">
                <b> Analyzed By: </b>
            </label>
            <label style="text-align: left; padding-left: 5px;display: inline-block;width: 85%;">
                <?php echo $level_2_analyst_print; ?>
            </label>
            <br/>
            <br/>
        </td>
    </tr>
    <tr>
        <td colspan="3" style="">
            <br/>
            <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                <b> Reviewed By: </b>
            </label>
            <label style="text-align: left; padding-left: 5px;display: inline-block;">
                <?php echo $level_2_reviewd_by; ?>
            </label>
            <br/>
            <br/>
            <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                <b> Date: </b>
            </label>
            <label style="text-align: left; padding-left: 5px;display: inline-block;">
                <?php echo $oos_data->level_2_reviewed_at; ?>
            </label>
            <br/>
            <br/>
        </td>
    </tr>
    <tr>
        <td colspan="3" style="">
            <br/>
            <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                <b> Approved By: </b>
            </label>
            <label style="text-align: left; padding-left: 5px;display: inline-block;">
                <?php echo $level_2_approved_by; ?>
            </label>
            <br/>
            <br/>
            <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                <b> Date: </b>
            </label>
            <label style="text-align: left; padding-left: 5px;display: inline-block;">
                <?php echo $oos_data->level_2_approved_at; ?>
            </label>
            <br/>
            <br/>
        </td>
    </tr>
    <tr>
        <td colspan="3" style="">
            <br/>
            <label style="text-align: left; padding-left: 5px;">
                <b> FOR CLIENT QA/QP USE ONLY </b>
            </label>
            <br/>
            <br/>
            <label style="text-align: left; padding-left: 5px;">
                <b> Client Ref.#: </b>
            </label>
            <br/>
            <br/>
            <label style="text-align: left; padding-left: 12px;">
                <?php echo " " . $oos_data->approval_description_2; ?>
                <br/>
                <br/>
                <br/>
                <br/>
                <br/>
                <label style="padding-left: 12px;">Name and Title</label>
                <br/><label style="padding-left: 12px;">(Signature)</label>
            </label>
            <br/>
            <br/>
        </td>
    </tr>
    <tr>
        <td colspan="3">
            <?php
            $checked1 = "checked='checked'";
            $checked2 = "";
            $style = "display:none;";
            if ($oos_data->level_3_required == 1) {
                $checked2 = "checked='checked'";
                $checked1 = "";
                $style = "";
            }
            ?>
            <label for="level_2_required">Is Further Investigation required? </label>
            <input style="margin-top:5px;" type="checkbox" name="level_2_required" id="level_2_required"
                   value="0" <?php echo $checked1; ?>/><label style="margin-left: 5px; margin-top: -2px;"> No </label>
            <input style="margin-top:5px;" type="checkbox" name="level_2_required" id="level_2_required"
                   value="1" <?php echo $checked2; ?> /><label style="margin-left: 5px; margin-top: -2px;"> Yes </label>
        </td>
    </tr>
</table>
<table style="width:100%; font-size: 12px;  <?php echo $style; ?> ">
    <tr>
        <td colspan="3" style="text-align: center; <?php echo $style; ?>">
            <div><b> Phase II ( Hypothesis Analysis ) </b></div>

        </td>
    </tr>
    <tr>
        <td colspan="3" style="">
            <label style="text-align: left; padding-left: 5px;">
                <b> Summery of the investigation </b>
            </label>
            <div class="text-div">
                <br/><?php echo preg_replace("/width:[0-9]+[a-z]{2};?/i", '', $oos_data->level_3_description); ?> <br
                        clear="all"/></div>
            <!--                    <div class="text-div"><?php echo $oos_data->level_3_description; ?> <br /></div> -->
        </td>
    </tr>
    <tr>
        <td colspan="3" style="">
            <br/>
            <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;vertical-align: top;">
                <b> Analyzed By: </b>
            </label>
            <label style="text-align: left; padding-left: 5px;display: inline-block;width: 85%;">
                <?php echo $level_3_analyst_print; ?>
            </label>
            <br/>
            <br/>
        </td>
    </tr>
    <tr>
        <td colspan="3" style="">
            <br/>
            <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                <b> Reviewed By: </b>
            </label>
            <label style="text-align: left; padding-left: 5px;display: inline-block;">
                <?php echo $level_3_reviewd_by; ?>
            </label>
            <br/>
            <br/>
            <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                <b> Date: </b>
            </label>
            <label style="text-align: left; padding-left: 5px;display: inline-block;">
                <?php echo $oos_data->level_3_reviewed_at; ?>
            </label>
            <br/>
            <br/>
        </td>
    </tr>
    <tr>
        <td colspan="3" style="">
            <br/>
            <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                <b> Approved By: </b>
            </label>
            <label style="text-align: left; padding-left: 5px;display: inline-block;">
                <?php echo $level_3_approved_by; ?>
            </label>
            <br/>
            <br/>
            <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                <b> Date: </b>
            </label>
            <label style="text-align: left; padding-left: 5px;display: inline-block;">
                <?php echo $oos_data->level_3_approved_at; ?>
            </label>
            <br/>
            <br/>
        </td>
    </tr>
    <tr>
        <td colspan="3" style="">
            <br/>
            <label style="text-align: left; padding-left: 5px;">
                <b> FOR CLIENT QA/QP USE ONLY </b>
            </label>
            <br/>
            <br/>
            <label style="text-align: left; padding-left: 5px;">
                <b> Client Ref.#: </b>
            </label>
            <br/>
            <br/>
            <label style="text-align: left; padding-left: 12px;">
                <?php echo " " . $oos_data->approval_description_3; ?>
                <br/>
                <br/>
                <br/>
                <br/>
                <br/>
                <label style="padding-left: 12px;">Name and Title</label>
                <br/><label style="padding-left: 12px;">(Signature)</label>
            </label>
            <br/>
            <br/>
        </td>
    </tr>
</table>
<?php
if (!empty($capa_details)) {
    if ($oos_data->is_capa_approved == 1) {
        ?>
        <br/><br/>
        <table style="width:100%; font-size: 12px;">
            <tr>
                <td colspan="3" style="text-align: center;">
                    CAPA Reference No. #: <?php echo $capa_ref_no; ?>
                </td>
            </tr>
        </table>
        <table style="width:100%; font-size: 12px;">
            <thead>
            <tr>
                <th style="width: 60%;text-align: center;">Action</th>
                <th style="width: 15%;text-align: center;">Action Owner</th>
                <th style="width: 15%;text-align: center;">Target Closure Date.</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $allCapaFiles = array();
            foreach ($capa_details as $capa) {
                $capa_documents = $this->Oos_model->get_oos_capa_documents_transaction($capa->id);
                $capa_documents_array = objectToArray($capa_documents);
                $capa_document = $capa_documents_array;
                $allCapaFiles = array_merge($allCapaFiles, $capa_document);
                ?>
                <tr>
                    <td style="padding-left: 5px;"><?php echo $capa->capa_text; ?></td>
                    <td style="text-align: center;">
                        <?php
                        $key = array_search($capa->capa_owner, array_column($all_users, 'id'));
                        echo $all_users[$key]['username'] . " " . $all_users[$key]['job_title'];
                        ?>
                    </td>
                    <td style="text-align: center;"><?php echo date('d-M-Y', strtotime($capa->target_date)); ?></td>
                </tr>
            <?php }
            ?>
            </tbody>
        </table>
        <?php
    }
}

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

$capa_documents_array = objectToArray($capa_documents);

$documents_array = objectToArray($documents);


$capa_document = $capa_documents_array;

$details_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'details_files'));
$impact_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'impact_files'));
$client_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'client_files'));

$client_files_2 = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'client_files_2'));
$client_files_3 = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'client_files_3'));
$l1_calculation_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l1_calculation_files'));
$l1_power_fail_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l1_power_fail_files'));
$l1_instrument_fail_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l1_instrument_fail_files'));
$l1_incorrect_instrument_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l1_incorrect_instrument_files'));
$l1_testing_error_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l1_testing_error_files'));
$l1_other_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l1_other_files'));
$level_1_description_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'level_1_description_files'));


$l2_condition_sample_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_condition_sample_files'));
$l2_instrument_calibration_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_instrument_calibration_files'));
$l2_reagent_used_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_reagent_used_files'));
$l2_volume_solution_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_volume_solution_files'));
$l2_check_dilution_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_check_dilution_files'));
$l2_working_standard_check_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_working_standard_check_files'));
$l2_cst_plate_checked_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_cst_plate_checked_files'));
$l2_glassware_checked_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_glassware_checked_files'));
$l2_hplc_check_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_hplc_check_files'));
$l2_mothod_of_analysis_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_mothod_of_analysis_files'));
$l2_assay_failure_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_assay_failure_files'));
$l2_dissilution_failure_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_dissilution_failure_files'));
$l2_rs_impurity_failure_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_rs_impurity_failure_files'));
$l2_analyst_trained_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_analyst_trained_files'));
$l2_concern_conduct_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_concern_conduct_files'));
$l2_previous_issue_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_previous_issue_files'));
$l2_other_1_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'l2_other_1_files'));
$level_2_description_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'level_2_description_files'));

$level_3_description_files = multiSearch($documents_array, array('type' => '3', 'sub_type' => 'level_3_description_files'));
?>


<br/><br/>
<table style="width:100%; font-size: 12px;">
    <tr>
        <td style="text-align: center;">
            Stationary
        </td>
    </tr>
    <?php
    if (!empty($impact_files)) {
        foreach ($impact_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }

    if (!empty($details_files)) {
        foreach ($details_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($client_files)) {
        foreach ($client_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($client_files_2)) {
        foreach ($client_files_2 as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($client_files_3)) {
        foreach ($client_files_3 as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l1_calculation_files)) {
        foreach ($l1_calculation_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l1_power_fail_files)) {
        foreach ($l1_power_fail_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l1_instrument_fail_files)) {
        foreach ($l1_instrument_fail_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l1_incorrect_instrument_files)) {
        foreach ($l1_incorrect_instrument_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l1_testing_error_files)) {
        foreach ($l1_testing_error_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l1_other_files)) {
        foreach ($l1_other_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($level_1_description_files)) {
        foreach ($level_1_description_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l2_condition_sample_files)) {
        foreach ($l2_condition_sample_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l2_instrument_calibration_files)) {
        foreach ($l2_instrument_calibration_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l2_reagent_used_files)) {
        foreach ($l2_reagent_used_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l2_volume_solution_files)) {
        foreach ($l2_volume_solution_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l2_check_dilution_files)) {
        foreach ($l2_check_dilution_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l2_working_standard_check_files)) {
        foreach ($l2_working_standard_check_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l2_cst_plate_checked_files)) {
        foreach ($l2_cst_plate_checked_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l2_glassware_checked_files)) {
        foreach ($l2_glassware_checked_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l2_hplc_check_files)) {
        foreach ($l2_hplc_check_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l2_mothod_of_analysis_files)) {
        foreach ($l2_mothod_of_analysis_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l2_assay_failure_files)) {
        foreach ($l2_assay_failure_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l2_dissilution_failure_files)) {
        foreach ($l2_dissilution_failure_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l2_rs_impurity_failure_files)) {
        foreach ($l2_rs_impurity_failure_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l2_analyst_trained_files)) {
        foreach ($l2_analyst_trained_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l2_concern_conduct_files)) {
        foreach ($l2_concern_conduct_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l2_previous_issue_files)) {
        foreach ($l2_previous_issue_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($l2_other_1_files)) {
        foreach ($l2_other_1_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($level_2_description_files)) {
        foreach ($level_2_description_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    if (!empty($level_3_description_files)) {
        foreach ($level_3_description_files as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }

    if (!empty($allCapaFiles)) {
        foreach ($allCapaFiles as $key => $doc) {
            echo "<tr><td>" . $doc['name'] . "</td></tr>";
        }
    }
    ?>
</table>
<div class="footer"></div>

</body>
</html>