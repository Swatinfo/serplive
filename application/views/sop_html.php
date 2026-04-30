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
$level_1_created_by = "";
$level_1_created_at = "";

$level_1_reviewd_by = "";
$level_1_reviewd_at = "";

$level_1_approved_by = "";
$level_1_approved_at = "";

foreach ($users as $u) {
    foreach ($sop_revisions as $revision) {
        if ($u->id == $revision->prepared_by) {
            if ($revision->revision_no == $sop->version) {

                $this->db->select('*');
                $this->db->from('old_user_job_title');

                $this->db->where('user_id', $u->id);
                $this->db->where('change_date <=', $revision->prepared_on);
                $this->db->order_by('change_date', 'DESC');

                $userData = $this->db->get()->row();
                if ($userData) {
                    $level_1_created_by = $userData->username . " - " . $userData->designation . ", ";
                } else {
                    $level_1_created_by = $u->username . " - " . $u->job_title . ", ";
                }
                $level_1_created_at = date('d-M-Y H:i:s', strtotime($revision->prepared_on));
            }
        }
        if ($u->id == $sop->reviewed_by) {

            $this->db->select('*');
            $this->db->from('old_user_job_title');

            $this->db->where('user_id', $u->id);
            $this->db->where('change_date <=', $sop->reviewed_at);
            $this->db->order_by('change_date', 'DESC');
            $userData = $this->db->get()->row();

            if ($userData) {
                $level_1_reviewd_by = $userData->username . " - " . $userData->designation . ", ";
            } else {
                $level_1_reviewd_by = $u->username . " - " . $u->job_title . ", ";
            }
            if ($sop->reviewed_at != '0000-00-00 00:00:00') {
                $level_1_reviewd_at = date('d-M-Y H:i:s', strtotime($sop->reviewed_at));
            } else {
                $level_1_reviewd_at = "";
            }
        }
        if ($u->id == $sop->approved_by) {
            $this->db->select('*');
            $this->db->from('old_user_job_title');

            $this->db->where('user_id', $u->id);
            $this->db->where('change_date <=', $sop->approved_at);
            $this->db->order_by('change_date', 'DESC');

            $userData = $this->db->get()->row();

            if ($userData) {
                $level_1_approved_by = $userData->username . " - " . $userData->designation . ", ";
            } else {
                $level_1_approved_by = $u->username . " - " . $u->job_title . ", ";
            }
            if ($sop->approved_at != '0000-00-00 00:00:00') {
                $level_1_approved_at = date('d-M-Y H:i:s', strtotime($sop->approved_at));
            } else {
                $level_1_approved_at = "";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Report Table</title>
    <style>
        @page {
            margin-top: 210px;
            margin-bottom: 50px;
            margin-right: 14px;
            margin-left: 20px;
            counter-reset: page;
        }

        /*            .footer {
                        border-top: 1px solid black;
                        width: 100%;
                        text-align: center;
                        position: fixed;
                        font-size: 12px;
                        bottom: 60px;
                    }
                    .footer .pagenum:before {
                        content:  counter(page) ;
                    }*/
        .header {
            position: fixed;
            top: -200px;
            left: 0px;
            right: 8px;
            height: 250px;
        }

        table {
            border-collapse: collapse;
            padding-bottom: 2px;
        }

        table tr {
            page-break-before: avoid;
            page-break-after: avoid;
        }

        table,
        td,
        th {
            border: 2px solid black;
        }

        .table_no_border,
        .table_no_border td,
        .table_no_border th {
            border: 0px solid black;
        }

        body {
            margin-top: 5px;
            margin-left: 1px;
            margin-right: 0px;
            padding: 5px;
            padding-bottom: 20px;
            border: 2px solid black;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
        }

        .html_table table {
            width: 100%;
            <?php if ($sop->id == 18) { ?>table-layout: fixed;
            <?php } ?>
        }

        <?php if ($sop->id == 18) { ?>.html_table table tr td {
            word-spacing: normal;
            word-break: break-all;
            white-space-collapse: collapse !important;
            word-wrap: break-word;
            text-wrap: auto !important;
            white-space: collapse balance;
            /* text-wrap-mode: wrap; */
            /* text-wrap-mode: wrap; */
            line-break: loose;
            text-orientation: sideways;
            text-align: start !important;
        }

        <?php } ?>
        .html_table td {
            padding-left: 5px;
        }

        .html_table table tr td:nth-last-child(-n+2) {
            /* max-width: 75px;
            width:75px; */
        }

        /* .table_no_border,
            .table_no_border td,
            .table_no_border th {
                border: 0px solid black;
            } */
        a::after {
            content: " (" attr(href) ")";
        }

        /*#pageNumber { content: counter(page) }*/
    </style>
</head>

<body>
    <div class="header">
        <?php
        $company_name = $this->session->userdata('company_name');
        ?>
        <table style="width:100%;">
            <tr>
                <td colspan="2" style="width:80%;">
                    <div style="font-size:18px;font-weight:bold;text-align: center;"><?php echo $company_name; ?></div>
                </td>
                <td style="width:20%;">
                    <div style="font-size:18px;font-weight:bold;margin-left:15px;margin-top:5px;margin-bottom:5px;"><img
                            width="140px" src="<?php echo base_url('/images/pdf_logo.png'); ?>" /></div>
                </td>

            </tr>
            <tr>
                <td colspan="3" style="text-align: center;">
                    STANDARD OPERATING PROCEDURE
                </td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: center;">
                    <?php echo $sop_title; ?>
                </td>
            </tr>
            <tr>
                <td style="text-align: center;">
                    Department
                </td>
                <td style="text-align: center;">
                    Reference No.
                </td>
                <td style="text-align: center;">
                    Supersedes
                </td>
            </tr>
            <tr>
                <td style="text-align: center;">
                    <?php echo $sop_department; ?>
                </td>
                <td style="text-align: center;">
                    <?php echo $sop_ref_no; ?>
                </td>
                <td style="text-align: center;">
                    <?php
                    if ($supersedes == -1) {
                        echo "N/A";
                    } else {
                        echo $supersedes;
                    }
                    ?>
                </td>
            </tr>
        </table>

    </div>



    <?php

    function strip_html_tags_own($text)
    {
        $text = preg_replace(
            array(
                // Remove invisible content
                '@<head[^>]*?>.*?</head>@siu',
                '@<style[^>]*?>.*?</style>@siu',
                '@<script[^>]*?.*?</script>@siu',
                '@<object[^>]*?.*?</object>@siu',
                '@<embed[^>]*?.*?</embed>@siu',
                '@<applet[^>]*?.*?</applet>@siu',
                '@<noframes[^>]*?.*?</noframes>@siu',
                '@<noscript[^>]*?.*?</noscript>@siu',
                '@<noembed[^>]*?.*?</noembed>@siu',
                // Add line breaks before and after blocks
                '@</?((address)|(blockquote)|(center)|(del))@iu',
                '@</?((div)|(h[1-9])|(ins)|(isindex)|(p)|(pre))@iu',
                '@</?((dir)|(dl)|(dt)|(dd)|(li)|(menu)|(ol)|(ul))@iu',
                '@</?((table)|(th)|(td)|(caption))@iu',
                '@</?((form)|(button)|(fieldset)|(legend)|(input))@iu',
                '@</?((label)|(select)|(optgroup)|(option)|(textarea))@iu',
                '@</?((frameset)|(frame)|(iframe))@iu',
            ),
            array(
                ' ',
                ' ',
                ' ',
                ' ',
                ' ',
                ' ',
                ' ',
                ' ',
                ' ',
                "\n\$0",
                "\n\$0",
                "\n\$0",
                "\n\$0",
                "\n\$0",
                "\n\$0",
                "\n\$0",
                "\n\$0",
            ),
            $text
        );
        return strip_tags($text);
    }

    $procedure = strip_tags($procedure, '<table><tr><td><th><p><ul><li><ol><br><br />');
    $procedure = preg_replace('/style=\\"[^\\"]*\\"/', '', $procedure);


    $definition = strip_tags($definition, '<table><tr><td><th><p><ul><li><ol><br><br />');
    $definition = preg_replace('/style=\\"[^\\"]*\\"/', '', $definition);

    $references = strip_tags($references, '<table><tr><td><th><p><ul><li><ol><br><br />');
    $references = preg_replace('/style=\\"[^\\"]*\\"/', '', $references);


    $responsibility = strip_tags($responsibility, '<table><tr><td><th><p><ul><li><ol><br><br />');
    $responsibility = preg_replace('/style=\\"[^\\"]*\\"/', '', $responsibility);

    $scope = strip_tags($scope, '<table><tr><td><th><p><ul><li><ol><br><br />');
    $scope = preg_replace('/style=\\"[^\\"]*\\"/', '', $scope);

    $purpose = strip_tags($purpose, '<table><tr><td><th><p><ul><li><ol><br><br />');
    $purpose = preg_replace('/style=\\"[^\\"]*\\"/', '', $purpose);


    //        $procedure = preg_replace('/>\s+</', "><", $procedure);

    echo "<div class='html_table'>";
    echo "<div style='text-decoration: underline;font-weight:bold;'> Purpose / Objective </div>";
    echo "<div style=''>" . $purpose . "</div>";
    echo "<div style='text-decoration: underline;font-weight:bold;'> Scope </div>";
    echo "<div style=''>" . $scope . "</div>";
    echo "<div style='text-decoration: underline;font-weight:bold;'> Responsibility </div>";
    echo "<div style=''>" . $responsibility . "</div>";
    echo "<div style='text-decoration: underline;font-weight:bold;'> Procedure </div>";
    echo "<div style='page-break-inside: auto;'>" . $procedure . "</div>";
    echo "<div style='text-decoration: underline;font-weight:bold;'> Definitions </div>";
    echo "<div style=''>" . $definition . "</div>";
    echo "<div style='text-decoration: underline;font-weight:bold;'> References </div>";
    echo "<div style=''>" . $references . "</div>";
    echo "<div style='text-decoration: underline;font-weight:bold;'> Revision History </div>";
    echo "</div><br />";
    ?>
    <table style="width:100%;border-collapse: collapse;">

        <tr>
            <th style="width:15%;text-align: center;">Revision No</th>
            <th style="width:20%;text-align: center;">Effective Date</th>
            <th style="width:65%;text-align: center;">Revision Summary</th>
        </tr>
        <?php
        foreach ($sop_revisions as $revision) {
            $effective_date = "";
            if ($revision->effective_date !== "0000-00-00") {
                $effective_date = date('d-M-Y', strtotime($revision->effective_date));
            }
        ?>
            <tr>
                <td style="width:15%;text-align: center;">
                    <?php
                    $num_padded = sprintf("%02d", $revision->revision_no);
                    echo $num_padded;
                    //                        echo $revision->revision_no;
                    ?>
                </td>
                <td style="width:20%;text-align: center;"><?php echo $effective_date; ?></td>
                <td style="width:65%;"><?php echo $revision->summary; ?></td>
            </tr>
        <?php } ?>
    </table>
    <br /><br />
    <table style="width:100%; font-size: 12px;">
        <tr>
            <td style="text-align: center;">
                Stationary
            </td>
        </tr>
        <?php
        $show_last = false;
        if ($effective_date == "0000-00-00") {
            $show_last = true;
        }
        if (!empty($sop_documents)) {
            if ($show_last == true) {
                foreach ($sop_documents as $key => $sop_document) {
                    echo "<tr><td>" . $sop_document->name . "</td></tr>";
                }
            } else {
                $count = count($sop_documents);
                foreach ($sop_documents as $key => $sop_document) {
                    if (($key + 1) < $count) {
                        echo "<tr><td>" . $sop_document->name . "</td></tr>";
                    }
                }
            }
        }
        ?>

    </table>
    <br />
    <br />
    <table style="width:100%; font-size: 12px;">
        <tr>
            <td colspan="3" style="">
                <br />
                <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                    <b> Created By: </b>
                </label>
                <label style="text-align: left; padding-left: 5px;display: inline-block;">
                    <?php echo $level_1_created_by; ?>
                </label>
                <br />
                <br />
                <label style="text-align: left; padding-left: 5px;width: 90px;display: inline-block;">
                    <b> Date: </b>
                </label>
                <label style="text-align: left; padding-left: 5px;display: inline-block;">
                    <?php echo $level_1_created_at; ?>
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
                    <?php echo $level_1_reviewd_at; ?>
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
                    <?php echo $level_1_approved_at; ?>
                </label>
                <br />
                <br />
            </td>
        </tr>
    </table>
    <?php
    //        echo "<div style='padding-left:1em'>" . $revision_history . "</div>";
    ?>
</body>

</html>