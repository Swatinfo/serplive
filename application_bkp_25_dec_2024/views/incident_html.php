<?php
/*
 * To change this license header, chincidente License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
function getMimeType($filename)
{
    $mimetype = false;
    if (function_exists('finfo_fopen')) {
        // open with FileInfo
    } elseif (function_exists('getimagesize')) {
        // open with GD
    } elseif (function_exists('exif_imagetype')) {
        // open with EXIF
    } elseif (function_exists('mime_content_type')) {
        $mimetype = mime_content_type($filename);
    }
    return $mimetype;
}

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
$incident_data = $incident_data[0];

$level_1_analysts = explode(",", $incident_data->level_1_analyst);


$level_1_analyst_print = "";
$level_2_analyst_print = "";

$created_by = "";
$created_at = "";
$level_1_reviewd_by = "";
$level_2_reviewd_by = "";


$level_1_approved_by = "";
$level_2_approved_by = "";


$created_at = date('d-M-Y H:i:s', strtotime($incident_data->created_date));

foreach ($users as $u) {

    if (in_array($u->id, $level_1_analysts)) {

        $this->db->select('*');
        $this->db->from('old_user_job_title');

        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', date('Y-m-d H:i:s', strtotime($incident_data->level_1_reviewed_at)));
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $level_1_analyst_print .= $userData->username . " - " . $userData->designation . ", ";
        } else {
            $level_1_analyst_print .= $u->username . " - " . $u->job_title . ", ";
        }


    }

    if ($u->id == $incident_data->created_by) {
        $this->db->select('*');
        $this->db->from('old_user_job_title');

        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', date('Y-m-d H:i:s', strtotime($incident_data->created_date)));
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $created_by .= $userData->username . " - " . $userData->designation . ", ";
        } else {
            $created_by = $level_1_reviewd_by = $u->username . " - " . $u->job_title;
        }
    }
    if ($u->id == $incident_data->level_1_reviewed_by) {
        $this->db->select('*');
        $this->db->from('old_user_job_title');

        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', date('Y-m-d H:i:s', strtotime($incident_data->level_1_reviewed_at)));
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $level_1_reviewd_by .= $userData->username . " - " . $userData->designation . ", ";
        } else {
            $level_1_reviewd_by = $u->username . " - " . $u->job_title;
        }
    }
    if ($u->id == $incident_data->level_2_reviewed_by) {
        $this->db->select('*');
        $this->db->from('old_user_job_title');

        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', date('Y-m-d H:i:s', strtotime($incident_data->level_2_reviewed_at)));
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $level_2_reviewd_by .= $userData->username . " - " . $userData->designation . ", ";
        } else {
            $level_2_reviewd_by = $u->username . " - " . $u->job_title;
        }
    }


    if ($u->id == $incident_data->level_1_approved_by) {
        $this->db->select('*');
        $this->db->from('old_user_job_title');

        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', date('Y-m-d H:i:s', strtotime($incident_data->level_1_approved_at)));
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $level_1_approved_by .= $userData->username . " - " . $userData->designation . ", ";
        } else {
            $level_1_approved_by = $u->username . " - " . $u->job_title;
        }
    }
    if ($u->id == $incident_data->level_2_approved_by) {
        $this->db->select('*');
        $this->db->from('old_user_job_title');

        $this->db->where('user_id', $u->id);
        $this->db->where('change_date <=', date('Y-m-d H:i:s', strtotime($incident_data->level_2_approved_at)));
        $this->db->order_by('change_date', 'DESC');

        $userData = $this->db->get()->row();
        if ($userData) {
            $level_2_approved_by .= $userData->username . " - " . $userData->designation . ", ";
        } else {
            $level_2_approved_by = $u->username . " - " . $u->job_title;
        }
    }


    if ($incident_data->created_date != '0000-00-00 00:00:00') {
        $incident_data->created_date = date('d-M-Y H:i:s', strtotime($incident_data->created_date));
    }
    if ($incident_data->level_1_reviewed_at != '0000-00-00 00:00:00') {
        $incident_data->level_1_reviewed_at = date('d-M-Y H:i:s', strtotime($incident_data->level_1_reviewed_at));
    }
    if ($incident_data->level_2_reviewed_at != '0000-00-00 00:00:00') {
        $incident_data->level_2_reviewed_at = date('d-M-Y H:i:s', strtotime($incident_data->level_2_reviewed_at));
    }


    if ($incident_data->level_1_approved_at != '0000-00-00 00:00:00') {
        $incident_data->level_1_approved_at = date('d-M-Y H:i:s', strtotime($incident_data->level_1_approved_at));
    }
    if ($incident_data->level_2_approved_at != '0000-00-00 00:00:00') {
        $incident_data->level_2_approved_at = date('d-M-Y H:i:s', strtotime($incident_data->level_2_approved_at));
    }
}
?>
    <!DOCTYPE html>
    <html>
    <head>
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
                page-break-inside: auto;
                min-width: 100%;
            }

            td, th {
                border: 2px solid black;
                vertical-align: top;
                margin-top: -4px;
                word-break: break-all;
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
        </style>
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
                    incident Investigation ID #: <?php echo $incident_data->reference_no; ?>
                </td>
            </tr>
        </table>
    </div>
    <table style="width:100%; font-size: 13px;">

        <tr>
            <td style="text-align: left; padding-left: 5px;width:25%;">
                Product ID <br/>
            </td>
            <td style="text-align: left; padding-left: 5px;width:50%;">
                <?php
                $test_ref_no = str_replace(",", ", ", $incident_data->testing_ref_no);
                $test_ref_no = preg_replace('!\s+!', ' ', $test_ref_no);

                echo $test_ref_no;
                ?>
            </td>
            <td style="text-align: center; padding-left: 5px;width:25%;">
                Incident Investigation Initiation Date:
                <br/><?php echo date('d-M-Y', strtotime($incident_data->incident_init_date)); ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: left; padding-left: 5px;">
                Product Name <br/>
            </td>
            <td colspan="" style="text-align: left; padding-left: 5px;">
                <?php
                $product_name = str_replace(",", ", ", $product_name);
                $product_name = preg_replace('!\s+!', ' ', $product_name);


                echo $product_name; 
                if($test_ref_no == "NA" || $test_ref_no == "N/A"){
                    echo "NA";
                }
                ?>
            </td>
            <td style="text-align: center; padding-left: 5px;">
                Incident Date Time: <br/><?php echo date('d-M-Y H:i', strtotime($incident_data->incident_date)); ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: left; padding-left: 5px;">
                Batch No. <br/>
            </td>
            <td colspan="2" style="text-align: left; padding-left: 5px;">
                <?php
                $batch_no = str_replace(",", ", ", $batch_no);
                $batch_no = preg_replace('!\s+!', ' ', $batch_no);


                echo $batch_no; 
                if($test_ref_no == "NA" || $test_ref_no == "N/A"){
                    echo "NA";
                }?>
            </td>

        </tr>
        <tr>
            <td style="text-align: left; padding-left: 5px;">
                Expiry Date <br/>
            </td>
            <td colspan="2" style="text-align: left; padding-left: 5px;">
                <?php
                $expiry_date = str_replace(",", ", ", $expiry_date);
                $expiry_date = preg_replace('!\s+!', ' ', $expiry_date);

                echo $expiry_date;
                if($test_ref_no == "NA" || $test_ref_no == "N/A"){
                    echo "NA";
                }
                ?>
            </td>
        </tr>

        <tr>
            <td style="text-align: left; padding-left: 5px;">
                Equipment affected. <br/>
                (Equipment ID)
            </td>
            <td colspan="2" style="text-align: left; padding-left: 5px;">
                <?php echo $incident_data->maintainence_ref_no; ?> <br/>
                <?php echo $equipment_details; ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: left; padding-left: 5px;">
                Incident Type <br/>
            </td>
            <td colspan="2" style="text-align: left; padding-left: 5px;">
                <?php
                $i_types = array(
                    "1" => "Man",
                    "2" => "Material",
                    "3" => "Method",
                    "4" => "Machines",
                    "5" => "Measurement",
                    "6" => "Mother Nature",
                );
                foreach ($i_types as $key => $i_type) {
                    if ($key == $incident_data->i_type) {
                        echo $i_type;
                    }
                }
                ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: left; padding-left: 5px;">
                Incident Category <br/>
            </td>
            <td colspan="2" style="text-align: left; padding-left: 5px;">
                <?php
                if ($incident_data->category == 1) {
                    echo "Major";
                }

                if ($incident_data->category == 2) {
                    echo "Minor";
                }

                if ($incident_data->category == 3) {
                    echo "Critical";
                }
                ?>
            </td>
        </tr>
        <tr>
            <td style="text-align: left; padding-left: 5px;">
                System(s) / Process affected.
            </td>
            <td colspan="2" style="text-align: left; padding-left: 5px;">
                <?php echo $incident_data->impact; ?>
            </td>
        </tr>
    </table>

    <table style="width:100%; font-size: 12px;">


        <tr>
            <td colspan="3" style="">
                <label style="text-align: left; padding-left: 5px;">
                    <b> Details of incident </b>
                </label>
                <div class="text-div"><?php echo $incident_data->details; ?> <br clear="all"/></div>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="">
                <label style="text-align: left; padding-left: 5px;">
                    <b> Summery of Investigation </b>
                </label>
                <div class="text-div"><?php echo $incident_data->investigation; ?> <br clear="all"/></div>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="">
                <label style="text-align: left; padding-left: 5px;">
                    <b> Corrective Actions </b>
                </label>
                <div class="text-div"><?php echo $incident_data->corrective_action; ?> <br clear="all"/></div>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="">
                <label style="text-align: left; padding-left: 5px;">
                    <b> Has historiological check performed? </b>
                </label>
                <div class="text-div"><?php echo $incident_data->has_history; ?> <br clear="all"/></div>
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
                    <?php echo $incident_data->level_1_reviewed_at; ?>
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
                    <?php echo $incident_data->level_1_approved_at; ?>
                </label>
                <br/>
                <br/>
            </td>
        </tr>


    </table>
    <?php
    if (!empty($capa_details)) {
        if ($incident_data->is_capa_approved == 1) {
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
                    $capa_documents = $this->Incident_model->get_incident_capa_documents_transaction($capa->id);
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
                <? }
                ?>
                </tbody>
            </table>
            <?php
        }
    }
    //    $capa_documents_array = objectToArray($capa_documents);
    //    $capa_document = $capa_documents_array;

    $documents_array = objectToArray($documents);


    $details_files = multiSearch($documents_array, array('type' => '6', 'sub_type' => 'incident_details_files'));
    $impact_files = multiSearch($documents_array, array('type' => '6', 'sub_type' => 'incident_impact_files'));
    $corrective_files = multiSearch($documents_array, array('type' => '6', 'sub_type' => 'incident_corrective_action_files'));
    $investingation_files = multiSearch($documents_array, array('type' => '6', 'sub_type' => 'incident_investigation_files'));
    ?>
    <br/><br/>
    <table style="width:100%; font-size: 12px;">
        <tr>
            <td style="text-align: center;">
                Stationary
            </td>
        </tr>
        <?php
        if (!empty($details_files)) {
            foreach ($details_files as $key => $doc) {
                echo "<tr><td>" . $doc['name'] . "</td></tr>";
            }
        }
        if (!empty($impact_files)) {
            foreach ($impact_files as $key => $doc) {
                echo "<tr><td>" . $doc['name'] . "</td></tr>";
            }
        }
        if (!empty($corrective_files)) {
            foreach ($corrective_files as $key => $doc) {
                echo "<tr><td>" . $doc['name'] . "</td></tr>";
            }
        }
        if (!empty($investingation_files)) {
            foreach ($investingation_files as $key => $doc) {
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
<?php } ?>