<style>
    @page { margin-top: 210px;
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
    .header { position: fixed; top: -180px; left: 0px; right: 8px; height: 210px;  }
    table {
        border-collapse: collapse;
        padding-bottom: 2px;
        width: 100%;
    }
    table tr {
        page-break-before: avoid;
        page-break-after: avoid;
    }
    table, td, th {
        border: 2px solid black;
    }
    .table_no_border,.table_no_border td,.table_no_border th {
        border: 0px solid black;
    }
    body {
        margin-top:5px;
        margin-left:1px;
        margin-right: 0px;
        padding: 5px;
        padding-bottom: 20px;
        border: 2px solid black;
        font-family:Arial, Helvetica, sans-serif;
        font-size: 14px; 
    }
    
    /*#pageNumber { content: counter(page) }*/
</style>
<?php
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

if (!function_exists('objectToArray')) {

    function objectToArray($d) {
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

    function multiSearch(array $array, array $pairs) {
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
$company_name = $this->session->userdata('company_name');
$all_users = objectToArray($users);
$level_1_created_by = "";
$level_1_created_at = "";

$level_1_reviewd_by = "";
$level_1_reviewd_at = "";

$level_1_approved_by = "";
$level_1_approved_at = "";

foreach ($users as $u) {
    if ($u->id == $sop->prepared_by) {
        $level_1_created_by .= $u->username . " - " . $u->job_title . ", ";
        $level_1_created_at .= date('d-M-Y H:i:s', strtotime($sop->created_date));
    }
    if ($u->id == $sop->reviewed_by) {
        $level_1_reviewd_by .= $u->username . " - " . $u->job_title . ", ";

        if ($sop->reviewed_at != '0000-00-00 00:00:00') {
            $level_1_reviewd_at = date('d-M-Y H:i:s', strtotime($sop->reviewed_at));
        } else {
            $level_1_reviewd_at = "";
        }
    }
    if ($u->id == $sop->approved_by) {
        $level_1_approved_by .= $u->username . " - " . $u->job_title . ", ";
        if ($sop->approved_at != '0000-00-00 00:00:00') {
            $level_1_approved_at = date('d-M-Y H:i:s', strtotime($sop->approved_at));
        } else {
            $level_1_approved_at = "";
        }
    }
}

?>

<page backtop="1.8in" backbottom="20mm" backleft="10mm" backright="10mm" style="border:1px solid #000000;"> 
    <page_header > 
        <table  style="border: 1px solid black;border-collapse: collapse;margin-left:5%;">
            <tr style="border: 1px solid black;border-collapse: collapse;">
                <td colspan="2" style="width:70%;border: 1px solid black;border-collapse: collapse;">
                    <span style="font-size:18px;font-weight:bold;text-align: center;"><?php echo $company_name;?>. </span>
                </td>
                <td style="width:20%;border: 1px solid black;border-collapse: collapse;">
                    <div style="font-size:18px;font-weight:bold;margin-left:15px;margin-top:5px;margin-bottom:5px;"><img width="100px;" src="./images/logo_arc_pdf.jpg" /></div>
                </td>

            </tr>
            <tr style="border: 1px solid black;border-collapse: collapse;">
                <td colspan="3" style="text-align: center;border: 1px solid black;border-collapse: collapse;">
                    STANDARD OPERATING PROCEDURE
                </td>
            </tr>
            <tr style="border: 1px solid black;border-collapse: collapse;">
                <td colspan="3" style="text-align: center;border: 1px solid black;border-collapse: collapse;">
                    <?php echo $sop_title; ?>
                </td>
            </tr>
            <tr style="border: 1px solid black;border-collapse: collapse;">
                <td  style="text-align: center;border: 1px solid black;border-collapse: collapse;">
                    Department
                </td>
                <td  style="text-align: center;border: 1px solid black;border-collapse: collapse;">
                    Reference No.
                </td>
                <td  style="text-align: center;border: 1px solid black;border-collapse: collapse;">
                    Supersedes
                </td>
            </tr>
            <tr style="border: 1px solid black;border-collapse: collapse;">
                <td  style="text-align: center;border: 1px solid black;border-collapse: collapse;">
                    <?php echo $sop_department; ?>
                </td>
                <td  style="text-align: center;border: 1px solid black;border-collapse: collapse;">
                    <?php echo $sop_ref_no; ?>
                </td>
                <td  style="text-align: center;border: 1px solid black;border-collapse: collapse;">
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
    </page_header> 
    <page_footer style="text-align: center;"> 
        This document is confidential to <?php echo $company_name; ?>. User is responsible for confirming the current version prior to use.<br />
        This document has been created, reviewed and approved electronically.
        <br />Page: [[page_cu]] of [[page_nb]]
    </page_footer>
    
      

        <?php

        function strip_html_tags_own($text) {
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
                    ), array(
                ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ',
                "\n\$0", "\n\$0", "\n\$0", "\n\$0", "\n\$0", "\n\$0",
                "\n\$0", "\n\$0",
                    ), $text);
            return strip_tags($text);
        }

        $procedure = strip_tags($procedure, '<table><tr><td><th><p><ul><li><ol><br><br />');
        $procedure = preg_replace('/style=\\"[^\\"]*\\"/', '', $procedure);
//
//
        $definition = strip_tags($definition, '<table><tr><td><th><p><ul><li><ol><br><br />');
        $definition = preg_replace('/style=\\"[^\\"]*\\"/', '', $definition);
//
        $references = strip_tags($references, '<table><tr><td><th><p><ul><li><ol><br><br />');
        $references = preg_replace('/style=\\"[^\\"]*\\"/', '', $references);
//
//
        $responsibility = strip_tags($responsibility, '<table><tr><td><th><p><ul><li><ol><br><br />');
        $responsibility = preg_replace('/style=\\"[^\\"]*\\"/', '', $responsibility);
//
        $scope = strip_tags($scope, '<table><tr><td><th><p><ul><li><ol><br><br />');
        $scope = preg_replace('/style=\\"[^\\"]*\\"/', '', $scope);
//
        $purpose = strip_tags($purpose, '<table><tr><td><th><p><ul><li><ol><br><br />');
        $purpose = preg_replace('/style=\\"[^\\"]*\\"/', '', $purpose);

        $procedure = str_replace('�', ' ', $procedure);
        $definition = str_replace('�', ' ', $definition);
        $references = str_replace('�', ' ', $references);
        $responsibility = str_replace('�', ' ', $responsibility);
        $scope = str_replace('�', ' ', $scope);
        $purpose = str_replace('�', ' ', $purpose);


//        $procedure = preg_replace('/>\s+</', "><", $procedure);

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
        echo "<div style='text-decoration: underline;font-weight:bold;'> Revision History </div><br />";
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
        <table style="width:100%; font-size: 12px;" >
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
        <table style="width:100%; font-size: 12px;" >
            <tr>
                <td colspan="3" style="" >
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
                <td colspan="3" style="" >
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
                <td colspan="3" style="" >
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
    


</page>