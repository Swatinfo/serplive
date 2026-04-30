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

$capa_master = $view_capa_master[0];
$created_at = date('d-M-Y H:i:s', strtotime($capa_master->created_date));
$created_at_ori = $capa_master->created_date;


if ($capa_master->created_date != '0000-00-00 00:00:00') {
    $capa_master->created_date = date('d-M-Y H:i:s', strtotime($capa_master->created_date));
}

foreach ($users as $u) {


    if ($u->id == $capa_master->created_by) {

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
            min-width: 150px;
            max-width: 150px;
            width: 150px;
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
                    CAPA ID #: <?php echo trim($capa_master->capa_reference_no); ?></td>
            </tr>
        </table>
    </div>
    <table style="width:100%; font-size: 16px !important;">

        <tr>
            <td colspan="" style="text-align: left; padding-left: 5px; width: 20%;font-weight: bold;">
                Source of CAPA:
            </td>
            <td colspan="2" style="text-align: left; padding-left: 5px;  width: 80%;">
                <table style="border: 0px;">
                    <tr style="border: 0px;">
                        <!--                    <td style="border: 0px;">-->
                        <!--                        <input type="checkbox" name="final_classification_type"-->
                        <!--                               class=""-->
                        <!--                               value="1" -->
                        <?php //if ($capa_source == "SOP") echo "checked"; 
                        ?><!-- >-->
                        <!--                        SOP-->
                        <!--                    </td>-->
                        <!--                    <td style="border: 0px;">-->
                        <!--                        <input type="checkbox" name="final_classification_type"-->
                        <!--                               class=""-->
                        <!--                               value="1" -->
                        <?php //if ($capa_source == "Change Control") echo "checked"; 
                        ?><!-- >-->
                        <!--                        Change Control-->
                        <!--                    </td>-->
                        <td style="border: 0px;">
                            <input type="checkbox" name="final_classification_type"
                                class=""
                                value="1" <?php if ($capa_source == "Deviation") echo "checked"; ?>>
                            Deviation
                        </td>
                        <td style="border: 0px;">
                            <input type="checkbox" name="final_classification_type"
                                class=""
                                value="1" <?php if ($capa_source == "Complaints") echo "checked"; ?>>
                            Complaints
                        </td>
                        <td style="border: 0px;">
                            <input type="checkbox" name="final_classification_type"
                                class=""
                                value="1" <?php if ($capa_source == "RiskAssessment") echo "checked"; ?>>
                            Risk Assessment
                        </td>
                        <td style="border: 0px;">
                            <input type="checkbox" name="final_classification_type"
                                class=""
                                value="1" <?php if ($capa_source == "Other") echo "checked"; ?>>
                            Other
                        </td>
                    </tr>
                    <tr style="border: 0px;">

                        <td style="border: 0px;">
                            <input type="checkbox" name="final_classification_type"
                                class=""
                                value="1" <?php if ($capa_source == "Internal Audit") echo "checked"; ?>>
                            Internal Audit
                        </td>
                        <td style="border: 0px;">
                            <input type="checkbox" name="final_classification_type"
                                class=""
                                value="1" <?php if ($capa_source == "External Audit") echo "checked"; ?>>
                            External Audit
                        </td>
                        <td style="border: 0px;">
                            <input type="checkbox" name="final_classification_type"
                                class=""
                                value="1" <?php if ($capa_source == "Partner Audit") echo "checked"; ?>>
                            Partner Audit
                        </td>
                        <td style="border: 0px;">

                        </td>
                    </tr>
                </table>


            </td>
            <!--        <td style="text-align: center; padding-left: 5px;width: 30%;">-->
            <!--            <span style="font-weight: bold;">CAPA Date:</span> <br/>-->
            <!--            --><?php //echo date('d-M-Y', strtotime($capa_master->created_date)); 
                                ?>
            <!--        </td>-->
        </tr>
        <tr>
            <td colspan="" style="text-align: left; padding-left: 5px; width: 20%;font-weight: bold;">
                <b>Details of CAPA:</b>
            </td>
            <td colspan="2" style="text-align: left; padding-left: 5px;  width: 80%;">
                <?php if ($capa_master->type == 25) {
                    echo $capa_master->main_description;
                } else {
                    echo $capa_ref_record;
                } ?>
            </td>
        </tr>
    </table>
    <table style="width:100%; font-size: 15px;">
        <tr class="">
            <td colspan="3" style="text-align: center;">
                <label style="text-align: center !important; padding-left: 5px;width: 100%;">
                    <br />
                    <b style="text-align: center !important;width: 100%;"> Immediate Action Plan Details</b>
                    <br />
                    <br />
                </label>
            </td>
        </tr>

        <tr>
            <?php
            $allActionFiles = array();
            if ($capa_source == "Other") { ?>
                <td colspan="3">
                    <table style="width:100%; font-size: 15px;">
                        <thead>
                            <tr>
                                <th>Action Plan</th>
                                <th>Action Assigned to</th>
                                <th>Action Due Date</th>
                                <th>Completed By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $actionTransactions = $this->Capa_model->get_capa_action_transactions($capa_master->main_capa_id);
                            foreach ($actionTransactions as $actionRecord) {
                                $actionFiles = $this->Capa_model->get_capa_action_files($actionRecord->id);
                                if (count($actionFiles) > 0) {
                                    foreach ($actionFiles as $stFile) {
                                        $allActionFiles[] = $stFile->name;
                                    }
                                }
                            ?>
                                <tr>
                                    <td>
                                        <?php echo $actionRecord->action_plan; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $action_owner = "";
                                        $this->db->select('*');
                                        $this->db->from('old_user_job_title');
                                        $this->db->where('user_id', $actionRecord->action_owner);
                                        $this->db->where('change_date <=', $actionRecord->created_at);
                                        $this->db->order_by('change_date', 'DESC');
                                        $userData = $this->db->get()->row();
                                        if ($userData) {
                                            echo $action_owner = $userData->username . " - " . $userData->designation . ", ";
                                        } else {
                                            echo "";
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        if ($actionRecord->is_extended == 1) {
                                            echo date("d-M-Y", strtotime($actionRecord->extended_date));
                                        } else {
                                            echo date("d-M-Y", strtotime($actionRecord->due_date));
                                        } ?>
                                    </td>
                                    <td>
                                        <?php
                                        if ($actionRecord->is_verified == 1) {
                                            $action_completed = "";
                                            $this->db->select('*');
                                            $this->db->from('old_user_job_title');
                                            $this->db->where('user_id', $actionRecord->verified_by);
                                            $this->db->where('change_date <=', $actionRecord->verification_date);
                                            $this->db->order_by('change_date', 'DESC');
                                            $userData = $this->db->get()->row();
                                            if ($userData) {
                                                echo date("d-M-Y", strtotime($actionRecord->verification_date));
                                                echo "<br />" . $action_owner = $userData->username . " - " . $userData->designation . ", ";
                                            } else {
                                            }
                                        } else {
                                            echo "";
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php }
                            ?>
                        </tbody>
                    </table>
                </td>
            <?php } else { ?>
                <td colspan="3" style="text-align: center">N/A</td>
            <?php } ?>
        </tr>
    </table>
    <table style="width:100%; font-size: 15px;">
        <tr class="">
            <td colspan="3" style="text-align: center;">
                <label style="text-align: center !important; padding-left: 5px;width: 100%;">
                    <br />
                    <b style="text-align: center !important;width: 100%;"> Corrective and Preventative Action Plan
                        details</b>
                    <br />
                    <br />
                </label>
            </td>
        </tr>
        <tr>

            <td colspan="3">
                <table style="width:100%; font-size: 15px;">
                    <thead>
                        <tr>
                            <th>CAPA Details</th>
                            <!--                    <th>CAPA Description</th>-->
                            <th>Action Assigned to</th>
                            <th>CAPA Target Date</th>
                            <th>CAPA Completed By</th>
                            <th>CAPA Closed By</th>
                            <th>Effectivess Required?</th>
                            <th>Effectivess Cheked</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $allCapaFiles = array();
                        if (count($view_capa_master) > 0) {
                            foreach ($view_capa_master as $capaTrans) {
                                $capaFiles = $this->Capa_model->get_capa_files_from_parent_record($capaTrans->id);
                                if (count($capaFiles) > 0) {
                                    $details_files_dir = $capa_upload_dir;
                                    foreach ($capaFiles as $stFile) {
                                        $allActionFiles[] = $stFile->name;
                                    }
                                }
                        ?>
                                <tr>
                                    <td>
                                        <?php echo $capaTrans->capa_text; ?>
                                    </td>
                                    <!--                            <td>-->
                                    <!--                                --><?php //echo $capaTrans->capa_description; 
                                                                            ?>
                                    <!--                            </td>-->
                                    <td>
                                        <?php
                                        $capa_owner = "";
                                        $this->db->select('*');
                                        $this->db->from('old_user_job_title');
                                        $this->db->where('user_id', $capaTrans->capa_owner);
                                        $this->db->where('change_date <=', $capaTrans->target_date);
                                        $this->db->order_by('change_date', 'DESC');
                                        $userData = $this->db->get()->row();
                                        if ($userData) {
                                            echo $capa_owner = $userData->username . " - " . $userData->designation . ", ";
                                        } else {
                                            echo "";
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        echo date("d-M-Y", strtotime($capaTrans->target_date));
                                        if ($capaTrans->is_extended == 1) {
                                            echo "<br /><b>Extended Date:</b> <br />" . date("d-M-Y", strtotime($capaTrans->extended_date));
                                        }
                                        ?>

                                    </td>
                                    <td>
                                        <?php
                                        if ($capaTrans->completed_by != 0) {
                                            $action_completed = "";
                                            $this->db->select('*');
                                            $this->db->from('old_user_job_title');
                                            $this->db->where('user_id', $capaTrans->completed_by);
                                            $this->db->where('change_date <=', $capaTrans->competion_date);
                                            $this->db->order_by('change_date', 'DESC');
                                            $userData = $this->db->get()->row();
                                            if ($userData) {
                                                echo date("d-M-Y", strtotime($capaTrans->competion_date));
                                                echo "<br />" . $capa_owner = $userData->username . " - " . $userData->designation . ", ";
                                            } else {
                                            }
                                        } else {
                                            echo "N/A";
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        if ($capaTrans->is_closed == 1) {
                                            $action_completed = "";
                                            $this->db->select('*');
                                            $this->db->from('old_user_job_title');
                                            $this->db->where('user_id', $capaTrans->closed_by);
                                            $this->db->where('change_date <=', $capaTrans->closed_date);
                                            $this->db->order_by('change_date', 'DESC');
                                            $userData = $this->db->get()->row();
                                            if ($userData) {
                                                echo date("d-M-Y", strtotime($capaTrans->closed_date));
                                                echo "<br />" . $capa_owner = $userData->username . " - " . $userData->designation . ", ";
                                            } else {
                                            }
                                        } else {
                                            echo "N/A";
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php if ($capaTrans->close_effective_review_required == 1) {
                                            echo "Yes";
                                            echo "<br> By " . date("d-M-Y", strtotime($capaTrans->close_effective_review_date));
                                        } else {
                                            echo "N/A";
                                        } ?>
                                    </td>
                                    <td>
                                        <?php if ($capaTrans->close_effective_review_required == 1) {
                                            if ($capaTrans->effective_reviewed_by != 0) {
                                                $action_completed = "";
                                                $this->db->select('*');
                                                $this->db->from('old_user_job_title');
                                                $this->db->where('user_id', $capaTrans->effective_reviewed_by);
                                                $this->db->where('change_date <=', $capaTrans->effective_reviewed_date);
                                                $this->db->order_by('change_date', 'DESC');
                                                $userData = $this->db->get()->row();
                                                if ($userData) {
                                                    echo date("d-M-Y", strtotime($capaTrans->effective_reviewed_date));
                                                    echo "<br />" . $capa_owner = $userData->username . " - " . $userData->designation . ", ";
                                                } else {
                                                }
                                            } else {
                                                echo "Not Done";
                                            }
                                        } else {
                                            echo "N/A";
                                        } ?>
                                    </td>
                                </tr>
                            <?php }
                        } else { ?>
                            <td colspan="3" style="text-align: center">N/A</td>
                        <?php } ?>
                    </tbody>
                </table>
            </td>
        </tr>

        <?php

        /* created_by */
        $created_by = "";
        $created_date = "";
        if ($capa_master->created_by > 0) {
            $this->db->select('*');
            $this->db->from('old_user_job_title');
            $this->db->where('user_id', $capa_master->created_by);
            $this->db->where('change_date <=', $created_at_ori);
            $this->db->order_by('change_date', 'DESC');
            $userData = $this->db->get()->row();
            if ($userData) {
                $created_by .= $userData->username . " - " . $userData->designation . ", ";
            } else {
                // $created_by .= "--";
                $created_by .= $u->username . " - " . $u->job_title . ", ";
            }
            $created_date = date("d-M-Y H:i:s", strtotime($created_at_ori));
        }

        /* reviewd_by */
        $reviewd_by = "";
        $reviewd_date = "";
        if ($capa_master->reviewed_by > 0) {
            $reviewd_by = "";
            $this->db->select('*');
            $this->db->from('old_user_job_title');
            $this->db->where('user_id', $capa_master->reviewed_by);
            $this->db->where('change_date <=', $capa_master->reviewed_on);
            $this->db->order_by('change_date', 'DESC');
            $userData = $this->db->get()->row();
            if ($userData) {
                $reviewd_by .= $userData->username . " - " . $userData->designation . ", ";
            } else {
                // $reviewd_by .= "--";
                $reviewd_by .= $u->username . " - " . $u->job_title . ", ";
            }
            $reviewd_date = date("d-M-Y H:i:s", strtotime($capa_master->reviewed_on));
        }
        /* approved_by */
        $approved_by = "";
        $approval_date = "";

        // echo "<pre>" . print_r($capa_master, true) . "</pre>";
        if ($capa_master->approved_by > 0) {
            $approved_by = "";
            $this->db->select('*');
            $this->db->from('old_user_job_title');
            $this->db->where('user_id', $capa_master->approved_by);
            $this->db->where('change_date <=', $capa_master->approved_on);
            $this->db->order_by('change_date', 'DESC');
            $userData = $this->db->get()->row();
            if ($userData) {
                $approved_by .= $userData->username . " - " . $userData->designation . ", ";
            } else {



                $approved_by .= $u->username . " - " . $u->job_title . ", ";
            }
            $approval_date = date("d-M-Y H:i:s", strtotime($capa_master->approved_on));
        }

        ?>
        <tr>
            <td colspan="3" style="text-align: left;padding-left: 10px;">
                <br />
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
                    <br />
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
                    <br />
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
        <tr>
            <td colspan="3" style="text-align: center;">Stationery</td>
        </tr>

        <?php
        if (count($allActionFiles) > 0) {

            foreach ($allActionFiles as $stFile) {
        ?>
                <tr>
                    <td colspan="3"><?php echo $stFile; ?></td>
                </tr>
        <?php }
        }
        ?>

    </table>
    <div class="footer"></div>

</body>

</html>