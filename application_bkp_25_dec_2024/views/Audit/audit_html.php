<?php
/*
 * To change this license header, chincidente License Headers in Project Properties.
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
//$incident_data = $incident_data[0];
$audit_data = $audit_data[0];


$created_by = "";
$created_at = "";
$level_1_reviewd_by = "";
$level_2_reviewd_by = "";


$level_1_approved_by = "";
$level_2_approved_by = "";


$created_at = date('d-M-Y H:i:s', strtotime($audit_data->created_date));

foreach ($users as $u) {

    if ($u->id == $audit_data->created_by) {

        $this->db->select('*');
        $this->db->from('old_user_job_title');

        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', $audit_data->created_date);
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $created_by .= $userData->username . " - " . $userData->designation . ", ";
        } else {
            $created_by = $u->username . " - " . $u->job_title;
        }
    }


    if ($u->id == $audit_data->level_1_reviewed_by) {
        $this->db->select('*');
        $this->db->from('old_user_job_title');
        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', $audit_data->level_1_reviewed_at);
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $level_1_reviewd_by .= $userData->username . " - " . $userData->designation . ", ";
        } else {
            $level_1_reviewd_by = $u->username . " - " . $u->job_title;
        }
    }

    if ($u->id == $audit_data->level_1_approved_by) {
        $this->db->select('*');
        $this->db->from('old_user_job_title');
        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', $audit_data->level_1_approved_at);
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $level_1_approved_by .= $userData->username . " - " . $userData->designation . ", ";
        } else {
            $level_1_approved_by = $u->username . " - " . $u->job_title;
        }
    }
}
if ($audit_data->created_date != '0000-00-00 00:00:00') {
    $audit_data->created_date = date('d-M-Y H:i:s', strtotime($audit_data->created_date));
}
if ($audit_data->level_1_reviewed_at != '0000-00-00 00:00:00') {
    $audit_data->level_1_reviewed_at = date('d-M-Y H:i:s', strtotime($audit_data->level_1_reviewed_at));
}


if ($audit_data->level_1_approved_at != '0000-00-00 00:00:00') {
    $audit_data->level_1_approved_at = date('d-M-Y H:i:s', strtotime($audit_data->level_1_approved_at));
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Report Table</title>
    <style>
        @page {
            margin-top: 190px;
            margin-bottom: 60px;
            margin-right: 14px;
            margin-left: 20px;
            counter-reset: page;
        }

        .header {
            position: fixed;
            top: -150px;
            left: 0px;
            right: 3px;
            height: 170px;
        }

        table {
            border-collapse: collapse;
            vertical-align: top;
            page-break-inside: auto;
        }

        td,
        th {
            border: 2px solid black;
            vertical-align: top;
            margin-top: -4px;
        }

        .stationary td,
        th {
            border: 0px solid black !important;
            vertical-align: top;
            margin-top: -4px;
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
            /*                width: 100%;*/
            white-space: pre-wrap;
            word-wrap: break-word;

            /*overflow: hidden;*/
        }

        b {
            padding-top: 5px;
            padding-bottom: 5px;
        }
    </style>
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
                    <div style="font-size:18px;font-weight:bold;margin-left:15px;margin-top:5px;margin-bottom:5px;"><img
                            width="140px" src="<?php echo base_url('/images/logo_arc_pdf.jpg'); ?>" /></div>
                </td>

            </tr>

        </table>
        <table style="width:100%; font-size: 13px;">

            <tr>
                <td style="text-align: left; padding-left: 5px;width:25%;">
                    Audit Reference ID <br />
                </td>
                <td style="text-align: left; padding-left: 5px;width:50%;">
                    <?php echo $audit_data->arc_ref_no; ?>
                </td>
                <td style="text-align: center; padding-left: 5px;width:25%;">
                    Audit Date: <br /><?php echo date('d-M-Y', strtotime($audit_data->audit_date)); ?>
                </td>
            </tr>
            <tr>
                <td style="text-align: left; padding-left: 5px;">
                    Audit Type. <br />
                </td>
                <td colspan="2" style="text-align: left; padding-left: 5px;">
                    <?php
                    if ($audit_data->audit_type == 1) {
                        echo "Internal";
                    } else
                    if ($audit_data->audit_type == 2) {
                        echo "Extenral";
                    }
                    if ($audit_data->audit_type == 3) {
                        echo "Partner";
                    }
                    ?>
                </td>

            </tr>

        </table>
    </div>


    <?php
    if (!empty($audit_transactions)) {

        foreach ($audit_transactions as $audit_transaction) {
    ?>
            <table style="width:100%; font-size: 13px;">
                <tr>
                    <td colspan="3">
                        &nbsp;
                    </td>
                </tr>
                <tr style=>
                    <td style="text-align: left; padding-left: 5px;">
                        Observation Type. <br />
                    </td>
                    <td colspan="2" style="text-align: left; padding-left: 5px;">

                        <?php
                        if ($audit_transaction->observation_type == 1) {
                            echo "Critical";
                        } else if ($audit_transaction->observation_type == 2) {
                            echo "Major";
                        } else if ($audit_transaction->observation_type == 3) {
                            echo "Minor";
                        } else if ($audit_transaction->observation_type == 4) {
                            echo "Other";
                        } else if ($audit_transaction->observation_type == 5) {
                            echo "Recommandation";
                        }
                        ?>
                    </td>
                </tr>
                </tr>

                <tr>
                    <td colspan="3" style="text-align: left; padding-left: 5px;">
                        <label style="text-align: left; ">
                            <b> Details of Observation </b>
                        </label>

                        <br /><?php echo wordwrap($audit_transaction->details, 200, '<br />', true); ?> <br clear="all" />
                    </td>
                </tr>

                <tr>
                    <td colspan="3" style="text-align: left; ">
                        <label style="text-align: left; padding-left: 5px;">
                            <b> Response of Observation </b>
                        </label>
                        <br />
                        <?php echo $audit_transaction->response_details; ?> <br clear="all" />
                    </td>
                </tr>
                <tr>
                    <td style="text-align: left; padding-left: 5px;">
                        Is proposed preventive action required?
                    </td>

                    <td colspan="2" style="text-align: left; padding-left: 5px;">
                        <?php
                        if ($audit_transaction->is_capa_required == 1) {
                            echo "Yes";
                        } else {
                            echo "No";
                        }
                        ?>
                    </td>
                </tr>

                <?php
                if (count($audit_transaction->capa) > 0) {
                    foreach ($audit_transaction->capa as $capa_index => $capa_data) {
                        if ($capa_index == 0) {
                ?>

                            <tr>
                                <td style="text-align: left; padding-left: 5px;">
                                    Capa Reference Number. <br />
                                </td>
                                <td colspan="2" style="text-align: left; padding-left: 5px;">

                                    <?php echo $capa_data->capa_reference_no; ?>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3" style="">

                                    <table style="width:100%; font-size: 12px;">
                                        <thead>
                                            <tr>
                                                <th style="width: 60%;text-align: center;">Action</th>
                                                <th style="width: 15%;text-align: center;">Action Owner</th>
                                                <th style="width: 15%;text-align: center;">Target Closure Date.</th>
                                            </tr>
                                        </thead>
                                    </table>

                                </td>
                            </tr>
                            <tr>
                                <td style="padding-left: 5px;width: 60%;"><?php echo $capa_data->capa_text; ?></td>
                                <td style="text-align: center;width: 15%;">
                                    <?php
                                    $key = array_search($capa_data->capa_owner, array_column($all_users, 'id'));
                                    echo $all_users[$key]['username'] . " " . $all_users[$key]['job_title'];
                                    ?>
                                </td>
                                <td style="text-align: center;width: 15%;"><?php echo date('d-M-Y', strtotime($capa_data->target_date)); ?></td>
                            </tr>

                        <?php } else { ?>
                            <tr>
                                <td style="padding-left: 5px;width: 60%;"><?php echo $capa_data->capa_text; ?></td>
                                <td style="text-align: center;width: 15%;">
                                    <?php
                                    $key = array_search($capa_data->capa_owner, array_column($all_users, 'id'));
                                    echo $all_users[$key]['username'] . " " . $all_users[$key]['job_title'];
                                    ?>
                                </td>
                                <td style="text-align: center;width: 15%;"><?php echo date('d-M-Y', strtotime($capa_data->target_date)); ?></td>
                            </tr>
                <?php
                        }
                    }
                }
                ?>
            </table>
        <?php }
        ?>
        <table style="width:100%; font-size: 13px;">
            <?php
            foreach ($audit_transactions as $audit_index => $audit_transaction) {
                if ($audit_index == 0) {
            ?>
                    ?>
                    <tr>
                        <td colspan="3" style="text-align: center;">
                            Stationary
                        </td>
                    </tr>

                <?php
                }
                if (count($audit_transaction->documents_audit_files) > 0) {
                    foreach ($audit_transaction->documents_audit_files as $document_files) {
                        echo "<tr><td colspan='3'>" . $document_files->name . "</td></tr>";
                    }
                }
                if (count($audit_transaction->documents_response_files) > 0) {
                    foreach ($audit_transaction->documents_response_files as $document_files) {

                        echo "<tr><td colspan='3'>" . $document_files->name . "</td></tr>";
                    }
                }
                if (count($audit_transaction->capa) > 0) {
                    foreach ($audit_transaction->capa as $capa_index => $capa_data) {
                        if (count($capa_data->documents) > 0) {
                            foreach ($capa_data->documents as $document_files) {

                                echo "<tr><td colspan='3'>" . $document_files->name . "</td></tr>";
                            }
                        }
                    }
                }
                ?>
            <?php }
            ?>
        </table>
    <?php }
    ?>
    <table style="width:100%; font-size: 13px;">

        <tr>
            <td colspan="3" style="">
                <br />
                <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                    <b> Created By: </b>
                </label>
                <label style="text-align: left; padding-left: 5px;display: inline-block;">
                    <?php echo $created_by; ?>
                </label>
                <br />
                <br />
                <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                    <b> Date: </b>
                </label>
                <label style="text-align: left; padding-left: 5px;display: inline-block;">
                    <?php echo $created_at; ?>
                </label>
                <br />
                <br />
            </td>
        </tr>

        <tr>
            <td colspan="3" style="">
                <br />
                <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                    <b> Reviewed By: </b>
                </label>
                <label style="text-align: left; padding-left: 5px;display: inline-block;">
                    <?php echo $level_1_reviewd_by; ?>
                </label>
                <br />
                <br />
                <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                    <b> Date: </b>
                </label>
                <label style="text-align: left; padding-left: 5px;display: inline-block;">
                    <?php echo $audit_data->level_1_reviewed_at; ?>
                </label>
                <br />
                <br />
            </td>
        </tr>
        <tr>
            <td colspan="3" style="">
                <br />
                <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                    <b> Approved By: </b>
                </label>
                <label style="text-align: left; padding-left: 5px;display: inline-block;">
                    <?php echo $level_1_approved_by; ?>
                </label>
                <br />
                <br />
                <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                    <b> Date: </b>
                </label>

                <label style="text-align: left; padding-left: 5px;display: inline-block;">
                    <?php echo $audit_data->level_1_approved_at; ?>
                </label>
                <br />
                <br />
            </td>
        </tr>
    </table>

    <div class="footer"></div>
</body>

</html>