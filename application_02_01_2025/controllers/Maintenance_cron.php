<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


if (!defined('BACKUP_SERVER_URL'))
    define('BACKUP_SERVER_URL', MAIN_BACKUP_SERVER_URL);

if (!defined('BACKUP_DIRECTORY_URL'))
    define('BACKUP_DIRECTORY_URL', MAIN_BACKUP_SERVER_URL);

use \Firebase\JWT\JWT;
use GuzzleHttp\Client;

//include_once 'Secure_area.php';

class Maintenance_cron extends CI_Controller
{

    function __construct()
    {
        parent::__construct();

        //        if (!$this->Welcomemodel->is_logged_in()) {
        //            redirect('welcome');
        //        }

        $this->layouts->set_title(PRODUCT_NAME . "Management:Maintenance");

        $this->layouts
            ->add_include_css("css/sweetalert.css")
            ->add_include_css("css/bootstrap.min.css")
            ->add_include_css("fonts/font-awesome-4/css/font-awesome.min.css")
            ->add_include_css("css/AdminLTE.min.css")
            ->add_include_css("css/skin-blue.min.css");

        $this->layouts
            ->add_include_js("js/jquery.js")
            ->add_include_js("js/validate.js")
            // ->add_include_js("js/jQuery-2.1.4.min.js")
            ->add_include_js("js/bootstrap.min.js")
            ->add_include_js("js/app.min.js")
            ->add_include_js("js/sweetalert.min.js");
    }

    public function redirect_to_dashboard()
    {
        $data['arc_product'] = $this->Dashbord->count_arc_product();
        $data['client_product'] = $this->Dashbord->count_client_product();
        $data['testing_tracker'] = $this->Dashbord->count_testing_tracker();
        $data['arc_partners'] = $this->Dashbord->count_arc_partners();
        $data['permissions'] = $this->Groups_model->get_permissions($this->session->userdata('id'));
        return $data;
    }

    public function index()
    {
        $this->layouts->add_include_css("css/datatable/dataTables.bootstrap.css");

        $this->layouts
            ->add_include_js("js/datatable/jquery.dataTables.min.js")
            ->add_include_js("js/datatable/dataTables.bootstrap.min.js");

        $data['permissions'] = $this->Maintenance_model->get_permissions($this->session->userdata('id'));
        $data['maintenance'] = $this->Maintenance_model->get_all_records();
        //        $this->layouts->view("arc_maintenance_view", array(), $data, true);
    }

    function reset_logged_in_user()
    {
        $to_time = strtotime(date('Y-m-d H:i:s'));
        $all_users = $this->Users_model->get_all_user_login_reset();
        foreach ($all_users as $key => $user) {
            if ($user->id != 1) {
                $from_time = strtotime($user->last_logged_in);
                $mins = round(abs($to_time - $from_time) / 60, 2);
                echo "<br />\n" . ($key + 1) . ".  " . $user->username . $from_time . "    " . $to_time . "   Is logged in" . $user->is_logged_in;
                echo "<br />\n" . $mins . "<br />";
                if ($mins >= 10) {
                    $update_data = array(
                        'is_logged_in' => 0
                    );
                    $this->db->where('id', $user->id);
                    $this->db->update('users', $update_data);
                    //                echo "<br />" . $this->db->last_query();
                }
            }
        }


        $this->db->select('*', FALSE);
        $this->db->from('oos_master');
        $this->db->where('is_updated', 1);
        $rResult = $this->db->get();
        foreach ($rResult->result_array() as $key => $t) {
            $oos = (object)$t;
            if ($oos->testing_ref_no != "") {
                $allTests = explode(",", $oos->testing_ref_no);
                foreach ($allTests as $test) {
                    if ($test != "") {
                        $this->db->select('id', FALSE);
                        $this->db->from('arc_inventories');
                        $this->db->where('arc_ref', "$test");
                        $query = $this->db->get();
                        if ($query->num_rows() > 0) {
                            $row = $query->row();
                            //                                 echo "<pre>" . print_r($row, true) . "</pre>";


                            $this->db->select('*', FALSE);
                            $this->db->from('oos_testing_ref_no');
                            $this->db->where('arc_inventories_id', "$row->id");
                            $this->db->where('master_id', "$oos->id");
                            $query = $this->db->get();
                            if ($query->num_rows() > 0) {
                            } else {
                                $insertData = array(
                                    'master_id' => $oos->id,
                                    'arc_inventories_id' => $row->id,
                                    'is_delete' => 0,
                                );
                                $this->db->insert('oos_testing_ref_no', $insertData);
                            }
                        }
                    }
                }
            }
            if ($oos->maintainence_ref_no != "") {
                $allTests = explode(",", $oos->maintainence_ref_no);
                foreach ($allTests as $test) {
                    if ($test != "") {
                        $this->db->select('id', FALSE);
                        $this->db->from('arc_maintenance');
                        $this->db->where('arc_ref', "$test");
                        $query = $this->db->get();
                        if ($query->num_rows() > 0) {
                            $row = $query->row();
                            //                                 echo "<pre>" . print_r($row, true) . "</pre>";


                            $this->db->select('*', FALSE);
                            $this->db->from('oos_maintainence_ref_no');
                            $this->db->where('maintainence_id', "$row->id");
                            $this->db->where('master_id', "$oos->id");
                            $query = $this->db->get();
                            if ($query->num_rows() > 0) {
                            } else {
                                $insertData = array(
                                    'master_id' => $oos->id,
                                    'maintainence_id' => $row->id,
                                    'is_delete' => 0,
                                );
                                $this->db->insert('oos_maintainence_ref_no', $insertData);
                            }
                        }
                    }
                }
            }
        }
    }

    function send_email()
    {
        $this->load->library('email');

        $data['emails'] = [];
        $data['checklogin'] = "false";




        $this->load->library('email');

        $this->email->initialize(array(
            'protocol' => SMTP_MAIL_PROTOCOL,
            'smtp_host' => SMTP_MAIL_HOST,
            'smtp_port' => SMTP_MAIL_PORT,
            'smtp_user' => SMTP_MAIL_USERNAME,
            'smtp_pass' => SMTP_MAIL_PASSWORD,
            'smtp_crypto' => SMTP_MAIL_CRYPTO,
            'smtp_timeout' => SMTP_MAIL_TIMEOUT,
            'crlf' => SMTP_MAIL_CRLF,
            'newline' => SMTP_MAIL_NEW_LINE
        ));




        $from_email = FROM_EMAIL;
        $to_email = SYSTEM_DEVELOPER . ',' . OTHER_MUST_EMAIL . "," . QC_EMAIL . "," . QA_EMAIL;

        $before_days[] = date('Y-m-d', strtotime("+30 days"));
        $before_days[] = date('Y-m-d', strtotime("+15 days"));
        $before_days[] = date('Y-m-d', strtotime("+7 days"));
        $before_days[] = date('Y-m-d', strtotime("+3 days"));
        $before_days[] = date('Y-m-d', strtotime("+1 days"));

        foreach ($before_days as $key => $days) {

            $calibration_records = $this->Maintenance_model->get_calibration_date_data($days);

            $maintenance_records = $this->Maintenance_model->get_maintenance_date_data($days);


            if (count($calibration_records) > 0) {

                foreach ($calibration_records as $key => $callibration_data) {

                    $email_subject = "Calibration For " . $callibration_data->name . " with reference no " . $callibration_data->arc_ref . " needs to be done by ";

                    $email_subject .= date('d-M-Y', strtotime($days));
                    $email_content = "Hello \r\n Calibration for " . $callibration_data->name . "\r\n model no " . $callibration_data->model . "\r\n serial no " . $callibration_data->serial_no . "\r\n menufectured by " . $callibration_data->manufacturer . "\r\n with reference no " . $callibration_data->arc_ref . "  needs to be done by " . date('d-M-Y', strtotime($days));
                    $email_content .= "\r\n sent at " . date('d-M-Y H:i:s');

                    //                    $this->email->from($from_email, PRODUCT_DISPLAY_NAME .' System Administrator');
                    //                    $this->email->to($to_email);
                    //                    $this->email->subject($email_subject);
                    //                    $this->email->message($email_content);


                    $this->email->from($from_email, PRODUCT_DISPLAY_NAME);
                    $this->email->to($to_email);
                    $this->email->subject($email_subject);
                    $this->email->message($email_content);


                    if ($this->email->send())
                        $data['emails'][] = "Email sent for " . $callibration_data->arc_ref . " <br> " . $email_subject . " <br> " . $email_content;
                    else
                        $data['emails'][] = "Email could not be sent for " . $callibration_data->arc_ref . " <br> " . $email_subject . " <br> " . $email_content;
                }
            }
            if (count($maintenance_records) > 0) {

                foreach ($maintenance_records as $key => $maintenance_data) {


                    $email_subject = "Maintenance For " . $maintenance_data->name . " with reference no " . $maintenance_data->arc_ref . " needs to be done by ";

                    $email_subject .= date('d-M-Y', strtotime($days));

                    $email_content = "Hello \r\n Maintenance for " . $maintenance_data->name . "\r\n model no " . $maintenance_data->model . "\r\n serial no " . $maintenance_data->serial_no . "\r\n menufectured by " . $maintenance_data->manufacturer . "\r\n with reference no " . $maintenance_data->arc_ref . "  needs to be done by " . date('d-M-Y', strtotime($days));
                    $email_content .= "\r\n sent at " . date('d-M-Y H:i:s');

                    //                    $this->email->from($from_email, PRODUCT_DISPLAY_NAME .' System Administrator');
                    //                    $this->email->to($to_email);
                    //                    $this->email->subject($email_subject);
                    //                    $this->email->message($email_content);


                    $this->email->from($from_email, PRODUCT_DISPLAY_NAME);
                    $this->email->to($to_email);
                    $this->email->subject($email_subject);
                    $this->email->message($email_content);

                    if ($this->email->send())
                        $data['emails'][] = "Email sent for " . $maintenance_data->arc_ref . " <br> " . $email_subject . " <br> " . $email_content;
                    else
                        $data['emails'][] = "Email could not be sent for " . $maintenance_data->arc_ref . " <br> " . $email_subject . " <br> " . $email_content;
                }
            }
        }
        $this->layouts->view("email_form", array(), $data, false);
    }

    function upload_full_backup_files()
    {


        set_time_limit(0);
        ini_set('memory_limit', '20000M');

        define('BACKUP_SAVE_TO', BACKUP_SERVER_URL . '/backup_db'); // without trailing slash

        $backupFile = BACKUP_SAVE_TO . '/backup.zip';
        $filename = 'backup.zip';

        $json = file_get_contents(BACKUP_SERVER_URL . '/backup_db/arc_box_settings.json');
        $config = json_decode($json);


        $private_key = $config->boxAppSettings->appAuth->privateKey;
        $passphrase = $config->boxAppSettings->appAuth->passphrase;
        $key = openssl_pkey_get_private($private_key, $passphrase);


        $authenticationUrl = 'https://api.box.com/oauth2/token';

        //            $user_id = "200089866";
        $user_id = "215622209";
        $claims = [
            'iss' => $config->boxAppSettings->clientID,
            'sub' => $user_id,
            'box_sub_type' => 'user',
            'aud' => $authenticationUrl,
            'jti' => base64_encode(time()),
            'exp' => time() + 45,
            'kid' => $config->boxAppSettings->appAuth->publicKeyID
        ];


        $assertion = JWT::encode($claims, $key, 'RS512');


        $params = [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $assertion,
            'client_id' => $config->boxAppSettings->clientID,
            'client_secret' => $config->boxAppSettings->clientSecret
        ];

        $client = new Client();
        $response = $client->request('POST', $authenticationUrl, [
            'form_params' => $params
        ]);

        $data = $response->getBody()->getContents();
        $box_token = json_decode($data)->access_token;


        $this->db->select('*');
        $this->db->from('company_masters');
        $this->db->where('id', 0);
        $company_data = $this->db->get()->row();
        $file_id = $company_data->box_backup_file_id;
        $parent_id = $company_data->box_folder_id;
        if (!is_numeric($parent_id)) {
            $parent_id = "103291328676"; // arc box
        }


        $file_name = "backup.zip";

        exec('rm -rf ' . BACKUP_SERVER_URL . '/backup_db/backup.zip');

        if (exec('zip -r ' . BACKUP_SERVER_URL . '/backup_db/' . $file_name . BACKUP_DIRECTORY_URL)) {


            /*if (is_numeric($file_id)) {
                $cmd = "curl -X DELETE https://api.box.com/2.0/files/$file_id \
                    -H 'Authorization: Bearer $box_token'";

                $result = shell_exec($cmd);
                $result = json_decode($result);

//                $cmd = "curl -X DELETE https://api.box.com/2.0/files/$file_id/trash \
//                    -H 'Authorization: Bearer $box_token'";
//                $result = shell_exec($cmd);
//                $result = json_decode($result);
            }


            $backupFile = BACKUP_SERVER_URL . "/backup_db/backup.zip";

            $cmd = "curl https://upload.box.com/api/2.0/files/content \
            -H \"Authorization: Bearer $box_token\" -X POST \
            -F attributes='{\"name\":\"$filename\",\"parent\": {\"id\":\"$parent_id\"}}' \
            -F file=@\"$backupFile\"";

            $result1 = shell_exec($cmd);
            $result1 = json_decode($result1);
//        echo "<pre>".print_r($result1,true);

            $barcode_file_id = $result1->entries[0]->id;

            $update = "update company_masters set box_barcode_file_id = '" . $barcode_file_id . "' where id = 0 ";
            $this->db->query($update);*/
        }
    }

    function create_backup()
    {

        //        echo phpinfo();
        //        return;

        set_time_limit(0);
        ini_set('memory_limit', '20000M');

        $from_email = FROM_EMAIL;
        $to_email = SYSTEM_DEVELOPER . ',' . OTHER_MUST_EMAIL . "," . QA_EMAIL;

        define('DB_HOST', $this->db->hostname);
        define('DB_NAME', $this->db->database);
        define('DB_USER', $this->db->username);
        define('DB_PASSWORD', $this->db->password);
        define('BACKUP_SAVE_TO', BACKUP_SERVER_URL . '/backup_db'); // without trailing slash
        echo BACKUP_SAVE_TO;
        //        $time = time();
        //        $day = date('j', $time);
        //        if ($day == 1) {
        //            $date = date('Y-m-d', $time);
        //        } else {
        //            $date = $day;
        //        }

        $backupFile = BACKUP_SAVE_TO . '/' . DB_NAME . '.sql.gz';
        if (file_exists($backupFile)) {
            unlink($backupFile);
        }
        $command = 'mysqldump --opt -h ' . DB_HOST . ' -u ' . DB_USER . ' -p\'' . DB_PASSWORD . '\' ' . DB_NAME . ' --ignore-table=' . DB_NAME . '.notification | gzip > ' . $backupFile;
        exec($command);

        $file_name = "backup.zip";

        exec('rm -rf ' . BACKUP_SERVER_URL . '/backup_db/backup.zip');

        if (exec('zip -r ' . BACKUP_SERVER_URL . '/backup_db/' . $file_name . " " . BACKUP_DIRECTORY_URL)) {

            $email_subject = PRODUCT_DISPLAY_NAME . " Backup on " . date('d-m-Y');

            //            $email_subject .= date('d-M-Y', strtotime($days));

            $email_content = "Hello \r\n Full Backup has been generated successfully";
            $email_content .= "\r\n sent at " . date('d-M-Y H:i:s');




            $this->email->initialize(array(
                'protocol' => SMTP_MAIL_PROTOCOL,
                'smtp_host' => SMTP_MAIL_HOST,
                'smtp_port' => SMTP_MAIL_PORT,
                'smtp_user' => SMTP_MAIL_USERNAME,
                'smtp_pass' => SMTP_MAIL_PASSWORD,
                'smtp_crypto' => SMTP_MAIL_CRYPTO,
                'smtp_timeout' => SMTP_MAIL_TIMEOUT,
                'crlf' => SMTP_MAIL_CRLF,
                'newline' => SMTP_MAIL_NEW_LINE
            ));



            $this->email->from($from_email, PRODUCT_DISPLAY_NAME);
            $this->email->to($to_email);
            $this->email->subject($email_subject);
            $this->email->message($email_content);
            // $this->email->send();

        } else {


            $email_subject = PRODUCT_DISPLAY_NAME . " Backup on " . date('d-m-Y');

            //            $email_subject .= date('d-M-Y', strtotime($days));

            $email_content = "Hello \r\n An error has occurred while generating Full the backup";
            $email_content .= "\r\n sent at " . date('d-M-Y H:i:s');



            $this->email->initialize(array(
                'protocol' => SMTP_MAIL_PROTOCOL,
                'smtp_host' => SMTP_MAIL_HOST,
                'smtp_port' => SMTP_MAIL_PORT,
                'smtp_user' => SMTP_MAIL_USERNAME,
                'smtp_pass' => SMTP_MAIL_PASSWORD,
                'smtp_crypto' => SMTP_MAIL_CRYPTO,
                'smtp_timeout' => SMTP_MAIL_TIMEOUT,
                'crlf' => SMTP_MAIL_CRLF,
                'newline' => SMTP_MAIL_NEW_LINE
            ));


            $this->email->from($from_email, PRODUCT_DISPLAY_NAME);
            $this->email->to($to_email);
            $this->email->subject($email_subject);
            $this->email->message($email_content);
            $this->email->send();
        }


        //        $this->load->view('zip');
    }

    function create_db_backup()
    {

        set_time_limit(0);
        ini_set('memory_limit', '20000M');

        $from_email = FROM_EMAIL;
        $to_email = SYSTEM_DEVELOPER . "," . OTHER_MUST_EMAIL;

        define('DB_HOST', $this->db->hostname);
        define('DB_NAME', $this->db->database);
        define('DB_USER', $this->db->username);
        define('DB_PASSWORD', $this->db->password);
        define('BACKUP_SAVE_TO', BACKUP_SERVER_URL . '/backup_db'); // without trailing slash


        $backupFile = BACKUP_SAVE_TO . '/' . DB_NAME . '.sql.gz';
        if (file_exists($backupFile)) {
            unlink($backupFile);
        }

        $command = 'mysqldump --opt -h ' . DB_HOST . ' -u ' . DB_USER . ' -p\'' . DB_PASSWORD . '\' ' . DB_NAME . ' --ignore-table=' . DB_NAME . '.notification | gzip > ' . $backupFile;
        //exit;
        exec($command);

        if (file_exists($backupFile)) {



            $filename = DB_NAME . '.sql.gz';


            //            $json = file_get_contents(BACKUP_SERVER_URL.'/backup_db/box_settings.json');
            /* $json = file_get_contents(BACKUP_SERVER_URL . '/backup_db/arc_box_settings.json');
             $config = json_decode($json);


             $private_key = $config->boxAppSettings->appAuth->privateKey;
             $passphrase = $config->boxAppSettings->appAuth->passphrase;
             $key = openssl_pkey_get_private($private_key, $passphrase);


             $authenticationUrl = 'https://api.box.com/oauth2/token';

 //            $user_id = "200089866";
             $user_id = "215622209";
             $claims = [
                 'iss' => $config->boxAppSettings->clientID,
                 'sub' => $user_id,
                 'box_sub_type' => 'user',
                 'aud' => $authenticationUrl,
                 'jti' => base64_encode(time()),
                 'exp' => time() + 45,
                 'kid' => $config->boxAppSettings->appAuth->publicKeyID
             ];


             $assertion = JWT::encode($claims, $key, 'RS512');


             $params = [
                 'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                 'assertion' => $assertion,
                 'client_id' => $config->boxAppSettings->clientID,
                 'client_secret' => $config->boxAppSettings->clientSecret
             ];

             $client = new Client();
             $response = $client->request('POST', $authenticationUrl, [
                 'form_params' => $params
             ]);

             $data = $response->getBody()->getContents();
             $box_token = json_decode($data)->access_token;


             $this->db->select('*');
             $this->db->from('company_masters');
             $this->db->where('id', 0);
             $company_data = $this->db->get()->row();
             $file_id = $company_data->box_sql_file_id;

             $parent_id = $company_data->box_folder_id;

             if (!is_numeric($parent_id)) {
                 $parent_id = "103291328676"; // arc box
             }

             if (is_numeric($file_id)) {
                 $cmd = "curl -X DELETE https://api.box.com/2.0/files/$file_id \
                     -H 'Authorization: Bearer $box_token'";

                 $result = shell_exec($cmd);
                 $result = json_decode($result);


 //                 $cmd = "curl -X DELETE https://api.box.com/2.0/files/$file_id/trash \
 //                    -H 'Authorization: Bearer $box_token'";
 //
 //                $result = shell_exec($cmd);
 //                $result = json_decode($result);
             }

             $cmd = "curl https://upload.box.com/api/2.0/files/content \
             -H \"Authorization: Bearer $box_token\" -X POST \
             -F attributes='{\"name\":\"$filename\",\"parent\": {\"id\":\"$parent_id\"}}' \
             -F file=@\"$backupFile\"";

             $result1 = shell_exec($cmd);
             $result1 = json_decode($result1);

 //            echo "<pre>".print_r($result1,true)."</pre>";
 //            return;

             $uploaded_file_id = $result1->entries[0]->id;


             $update = "update company_masters set box_folder_id = '" . $parent_id . "', box_sql_file_id = '" . $uploaded_file_id . "' where id = 0 ";
             $this->db->query($update);*/

            $email_subject = PRODUCT_DISPLAY_NAME . " Backup on " . date('d-m-Y');

            $email_content = "Hello \r\n database Backup has been generated successfully";
            $email_content .= "\r\n sent at " . date('d-M-Y H:i:s');



            $this->email->initialize(array(
                'protocol' => SMTP_MAIL_PROTOCOL,
                'smtp_host' => SMTP_MAIL_HOST,
                'smtp_port' => SMTP_MAIL_PORT,
                'smtp_user' => SMTP_MAIL_USERNAME,
                'smtp_pass' => SMTP_MAIL_PASSWORD,
                'smtp_crypto' => SMTP_MAIL_CRYPTO,
                'smtp_timeout' => SMTP_MAIL_TIMEOUT,
                'crlf' => SMTP_MAIL_CRLF,
                'newline' => SMTP_MAIL_NEW_LINE
            ));

            $sendMail = false;
            $now = new DateTime();
            $begin = new DateTime('00:00');
            $end = new DateTime('00:59');

            if ($now >= $begin && $now <= $end) {
                $sendMail = true;
                $to_email = SYSTEM_DEVELOPER . ',' . OTHER_MUST_EMAIL;
            }

            $begin = new DateTime('03:00');
            $end = new DateTime('03:25');
            if ($now >= $begin && $now <= $end) {
                $sendMail = true;
                $to_email = 'mailmeonparsana@gmail.com';
            }

            $begin = new DateTime('06:00');
            $end = new DateTime('06:25');
            if ($now >= $begin && $now <= $end) {
                $sendMail = true;
                $to_email = 'mailmeonparsana@gmail.com';
            }

            $begin = new DateTime('09:00');
            $end = new DateTime('09:25');
            if ($now >= $begin && $now <= $end) {
                $sendMail = true;
                $to_email = 'mailmeonparsana@gmail.com';
            }

            $begin = new DateTime('12:00');
            $end = new DateTime('12:25');
            if ($now >= $begin && $now <= $end) {
                $sendMail = true;
                $to_email = 'mailmeonparsana@gmail.com';
            }


            $begin = new DateTime('15:00');
            $end = new DateTime('15:25');
            if ($now >= $begin && $now <= $end) {
                $sendMail = true;
                $to_email = 'mailmeonparsana@gmail.com';
            }


            $begin = new DateTime('18:00');
            $end = new DateTime('18:25');
            if ($now >= $begin && $now <= $end) {
                $sendMail = true;
                $to_email = 'mailmeonparsana@gmail.com';
            }


            $begin = new DateTime('21:00');
            $end = new DateTime('21:25');
            if ($now >= $begin && $now <= $end) {
                $sendMail = true;
                $to_email = 'mailmeonparsana@gmail.com';
            }


            echo "<br /><pre>...Came here.. send email..." . $sendMail . "...now... " . print_r($now, true) . "...begin..." . print_r($begin, true) . "...end..." . print_r($end, true) . "</pre>";

            if ($sendMail == 1) {

                // echo "<br /> Came to send email";
                $this->email->from($from_email, PRODUCT_DISPLAY_NAME);
                $this->email->to($to_email);
                $this->email->subject($email_subject);
                $this->email->message($email_content);
                $this->email->send();
                // $this->email->send(FALSE);

                // echo $this->email->print_debugger();
                // exit;

                log_message('error', 'backup completed and mail sent at' . date("d-M-Y H:i:s"), false);
            }
        } else {



            $email_subject = PRODUCT_DISPLAY_NAME . " Backup on " . date('d-m-Y');

            //            $email_subject .= date('d-M-Y', strtotime($days));

            $email_content = "Hello \r\n An error has occurred while generating database the backup";
            $email_content .= "\r\n sent at " . date('d-M-Y H:i:s');



            $this->email->initialize(array(
                'protocol' => SMTP_MAIL_PROTOCOL,
                'smtp_host' => SMTP_MAIL_HOST,
                'smtp_port' => SMTP_MAIL_PORT,
                'smtp_user' => SMTP_MAIL_USERNAME,
                'smtp_pass' => SMTP_MAIL_PASSWORD,
                'smtp_crypto' => SMTP_MAIL_CRYPTO,
                'smtp_timeout' => SMTP_MAIL_TIMEOUT,
                'crlf' => SMTP_MAIL_CRLF,
                'newline' => SMTP_MAIL_NEW_LINE
            ));


            $this->email->from($from_email, PRODUCT_DISPLAY_NAME);
            $this->email->to($to_email);
            $this->email->subject($email_subject);
            $this->email->message($email_content);
            $this->email->send();
        }


        //        $this->load->view('zip');
    }

    function send_stability_emails()
    {

        $this->load->model('Stability_model');


        $this->load->library('email');

        $this->email->initialize(array(
            'protocol' => SMTP_MAIL_PROTOCOL,
            'smtp_host' => SMTP_MAIL_HOST,
            'smtp_port' => SMTP_MAIL_PORT,
            'smtp_user' => SMTP_MAIL_USERNAME,
            'smtp_pass' => SMTP_MAIL_PASSWORD,
            'smtp_crypto' => SMTP_MAIL_CRYPTO,
            'smtp_timeout' => SMTP_MAIL_TIMEOUT,
            'crlf' => SMTP_MAIL_CRLF,
            'newline' => SMTP_MAIL_NEW_LINE
        ));




        $from_email = FROM_EMAIL;
        $to_email = SYSTEM_DEVELOPER . ',' . OTHER_MUST_EMAIL . "," . QA_EMAIL . "," . INVENTORY_EMAIL;


        $before_days[] = date('Y-m-d', strtotime("+30 days"));
        $before_days[] = date('Y-m-d', strtotime("+15 days"));
        $before_days[] = date('Y-m-d', strtotime("+10 days"));
        $before_days[] = date('Y-m-d', strtotime("+7 days"));
        $before_days[] = date('Y-m-d', strtotime("+3 days"));
        $before_days[] = date('Y-m-d', strtotime("+1 days"));

        $before_days[] = date('Y-m-d', strtotime("-1 days"));
        $before_days[] = date('Y-m-d', strtotime("-2 days"));
        $before_days[] = date('Y-m-d', strtotime("-3 days"));
        $before_days[] = date('Y-m-d', strtotime("-7 days"));
        $before_days[] = date('Y-m-d', strtotime("-10 days"));


        foreach ($before_days as $key => $days) {

            $stability_records = $this->Stability_model->get_stability_date_data($days);


            if (count($stability_records) > 0) {

                foreach ($stability_records as $key => $stability_data) {

                    $email_subject = "Stability with  reference no " . $stability_data->arc_ref . " needs to be pulled by " . date("d-M-Y", strtotime($stability_data->next_pull_date));

                    $email_subject .= date('d-M-Y', strtotime($days));
                    $email_content = "Hello \r\n Sample from Stability with reference no " . $stability_data->arc_ref . " needs to be pulled by " . date("d-M-Y", strtotime($stability_data->next_pull_date));
                    $email_content .= "\r\n sent at " . date('d-M-Y H:i:s');


                    $this->email->from($from_email, PRODUCT_DISPLAY_NAME);
                    $this->email->to($to_email);
                    $this->email->subject($email_subject);
                    $this->email->message($email_content);
                    $this->email->send();
                    //
                    //                    echo "..." . $this->email->print_debugger();
                    //                    echo "<br /> mail sent";
                }
            }
        }
    }



    public function update_training_status()
    {
        //        echo "came here";
        /* this method is used to update the status of the training to completed if all the users has completed the training */

        $this->db->select('*');
        $this->db->from('training_master');
        $this->db->where('status !=', 3);
        $res = $this->db->get();
        $all_trainings = $res->result();


        foreach ($all_trainings as $training) {
            $exam_id = $training->id;
            $all_status = $this->Training_model->get_all_training_users_status($exam_id);
            $completed = 1;
            foreach ($all_status as $status) {
                if ($status->effectivness_check == 0) {
                    $completed = 0;
                }
            }
            if ($completed == 1) {
                echo "<br />" . $query = "update training_master set status = 3 where id = " . $exam_id;
                $this->db->query($query);
            }
        }
    }

    public function generate_yearly_report($product_id = 0)
    {
        $this->db->save_queries = true;
        //        echo "came here";
        //        ini_set('display_errors', 1);
        //        ini_set('display_startup_errors', 1);
        //        error_reporting(E_ALL);

        //        ini_set('default_socket_timeout', 6000000);
        //        ini_set('memory_limit', '20000M');
        $start_date = (date('Y') - 1) . "-01-01 00:00:01";
        $end_date = (date('Y') - 1) . "-12-31 23:59:59";
        // $downloadYear = "2022";
        $downloadYear = (date('Y') - 1);

        $totalCOAs = 0;
        $allRefs = array();

        $allRefs[] = array("ref_no");

        $clients_data = $this->Client_products_model->get_all_clients();
        $all_client_products = array();
        $all_client_products_name = array();
        $final_client_products = array();


        foreach ($clients_data as $c) {
            $client_id = $c->id;

            $client_products = $this->Clients_model->add_time_clients_product_report($client_id, $product_id);
            if (!empty($client_products)) {


                foreach ($client_products as $cp) {
                    $total_products = "";
                    //                    if ($this->session->userdata('is_sys_admin') === '1') {
                    $sql = "SELECT count(*) as total_products FROM `arc_inventories` WHERE `client_product_id` = $cp->id AND `created` BETWEEN '$start_date' AND '$end_date'";
                    $query_res = $this->db->query($sql)->result();
                    $total_products = $query_res[0]->total_products;

                    $all_client_products[] = array($client_id, $cp->id);
                    $all_client_products_name[] = $cp->product_code . ' - ' . $cp->name . "--" . $total_products;

                    $final_client_products[] = array($c->name, $c->id, $cp->id, $cp->name, $cp->strength, $cp->short_name, "1", $c->client_code);
                    //                    }
                }
            }
        }
        //        echo count($all_client_products) . "<br /><br />";
        ////        echo "<pre>" . print_r($all_client_products, true) . "</pre>";
        ////        echo "<pre>" . print_r($all_client_products, true) . "</pre>";
        // echo count($final_client_products) . "<br /><br />";
        //        echo "<pre>" . print_r($final_client_products, true) . "</pre>";
        //        exit;
        $products = $final_client_products;


        $product_index = 1;

        //        echo "came here 1";
        //        exit;

        $files = [];


        $number = 1;
        $finalTotalBatches = 0;
        $finalTotalRecords = 0;
        foreach ($products as $index => $product_data) {
            $downloadYear1 = $downloadYear . "/" . $product_data[7];
            $dir = WEBSITE_DIRECTORY . '/Yearly_Reports_' . $downloadYear1;
            // Check if the directory exists
            if (file_exists($dir) && is_dir($dir)) {

                // Get the files of the directory as an array
                $scan_arr = scandir($dir);
                $files_arr = array_diff($scan_arr, array('.', '..'));
                // echo "<pre>"; print_r( $files_arr ); echo "</pre>";
                // Get each files of our directory with line break
                foreach ($files_arr as $file) {
                    //Get the file path
                    $file_path = $dir . "/" . $file;
                    // Get the file extension
                    $file_ext = pathinfo($file_path, PATHINFO_EXTENSION);
                    if ($file_ext == "html") {
                        $files[] = $file;
                    }
                }
            } else {
                $dir1 = "Yearly_Reports_" . $downloadYear1;
                if (!is_dir($dir1)) : mkdir($dir1, 0777, true);
                    // echo "..." . exec('whoami');
                    $chowner = "bitnami";
                    $chgroup = "bitnami";

                // echo "<br /> Chanign....." . exec("sudo chown -R " . $chowner . ":" . $chgroup . " " . $dir1 . " 2>&1", $output, $return_var);


                endif;
            }

            // echo "came here...<br />";
            $log = "";
            $log .= "Starts at..." . date('d-m-Y H:i:s') . "\n";

            /*  array(
                    0 => 'Crescent Pharma Limited', // client name
                    1 => '1', // client id
                    2 => '8', // product id
                    3 => 'Atenolol Tablets', // product name
                    4 => '25', // strength
                    5 => 'mg', // unit
                    6 => '1',
                ), */

            $product_index++;

            $client = $product_data[1];
            $product = $product_data[2];

            $filename = $product_data[7] . "_" . $product_data[0] . '-' . $product_data[1] . '-' . $product_data[2] . '-' . $product_data[3] . '-';
            $downloadFilename = $product_data[7] . "_" . $product_data[3] . '-';
            if ($product_data[4] != ".") {
                $filename .= '-' . $product_data[4];
                $downloadFilename .= '-' . $product_data[4];
            }
            if ($product_data[5] != ".") {
                $filename .= '-' . $product_data[5];
                $downloadFilename .= '-' . $product_data[5];
            }
            $filename = preg_replace('/[^A-Za-z0-9\-. ]/', '-', $filename);
            $downloadFilename = preg_replace('/[^A-Za-z0-9\-. ]/', '-', $downloadFilename);
            // echo "<br />" . $filename;
            $log .= $product_index . "..." . $filename . "\r\n <br /><br />";

            if (in_array(($filename . ".html"), $files)) {
                $log .= "\n Already Exists... \n";
                $fp = fopen(WEBSITE_DIRECTORY . "/Yearly_Reports_" . $downloadYear . "/0001log.txt", "a+");
                fwrite($fp, $log);
                fclose($fp);
                continue;
            }

            //            rename($dir."/".$filename.".html", $dir."/".$filename_new.".html");
            //            echo "...Changed...";

            //        }
            //        echo "everything complete...";
            //        exit;
            //        foreach ($products as $index => $product_data) {

            set_time_limit(0);
            ini_set('max_execution_time', 0);
            $this->db->select('SQL_CALC_FOUND_ROWS a.*,CONCAT_WS(cp.id, cp.name,cp.strength, u.short_name) as product_name,
            CONCAT_WS(c.id, c.client_code, c.name) as client_name,CONCAT_WS(user.username, a.created) as user_by, 
            s.id as s_id, s.name as s_name, s.color,a.id as t_id, cp.id as cp_id, cp.name as cp_name,cp.strength, 
            u.id as u_id, u.short_name, c.id as c_id, c.name as c_name, c.client_code as c_code, loc.id as loc_id, 
            loc.name as loc_name,user.username,csm.specification_id,csm.is_confirm,csm.created_by as csm_created_by,csv.version as specification_version', FALSE);
            $this->db->from('arc_inventories a');
            $this->db->join('client_products cp', 'a.client_product_id = cp.id', 'left');
            $this->db->join('client_specification_master csm', 'csm.product_id = a.client_product_id AND csm.client_id = a.client_id', 'left');
            //        $this->db->join('client_specification_master csm1', 'csm.product_id = a.client_product_id', 'left');
            $this->db->join('client_specification_versions csv', 'csv.id = a.version');
            $this->db->join('unit_masters u', 'cp.unit = u.id', 'left');
            $this->db->join('clients c', 'a.client_id = c.id', 'left');
            $this->db->join('status_masters s', 'a.status_master_id = s.id', 'left');
            $this->db->join('users user', 'user.id = a.created_by', 'left');
            $this->db->join('locations loc', 'a.location_id = loc.id', 'left');
            $this->db->where('cp.id', $product);
            $this->db->where('c.id', $client);
            $this->db->where('a.coa_sent_date >= ', date('Y-m-d', strtotime($start_date)));
            $this->db->where('a.coa_sent_date <= ', date('Y-m-d', strtotime($end_date)));
            $this->db->order_by('a.coa_sent_date');
            $rResult = $this->db->get();
            $query = $this->db->last_query();
            // echo "<br />Query..." . $query . "<br />";
            $this->db->select('FOUND_ROWS() AS found_rows');
            $iFilteredTotal = $this->db->get()->row()->found_rows;

            // Total data set length
            echo "<br />Total Recrods...." . $iTotal = $rResult->num_rows();


            //                $finalTotalRecords++;
            //                echo "<br />" . $finalTotalRecords . "..." . $iTotal . "..." . $finalTotalBatches += $iTotal;
            if ($iTotal == 0) {
                continue;
            }

            $all_tests = array();
            $all_results = array();
            foreach ($rResult->result_array() as $test_rec) {
                $test_rec = (object)$test_rec;
                //            print_r($test_rec);
                $arc_inv_id = $test_rec->t_id;
                $version = $test_rec->specification_version;
                $specification_id = $test_rec->specification_id;


                $arc_inv_data = $this->Client_specification_model->get_arc_inv_data($arc_inv_id);
                $version = $arc_inv_data->specification_version;
                $isOldVersion = 0;
                $latestVersions = $this->Client_specification_model->max_version($specification_id);
                if (!empty($latestVersions)) {
                    $latestVersions = $latestVersions[0];
                    //                echo "<pre>" . print_r($latestVersions,true) . "</pre>";
                    //                echo "....".$version."...".$latestVersions->version."...";
                    if ($version < $latestVersions->version) {
                        $isOldVersion = 1;
                    }
                }

                $client_speci = $this->Client_specification_model_new->get_client_speci($specification_id);
                $method_specification_master = $this->Client_specification_model->get_client_specification($specification_id, $version, $arc_inv_id, $isOldVersion, 0);

                if (count($method_specification_master) >= 1) {
                    // echo "<br /> Ref No:" . $test_rec->arc_ref;

                    $master_res = array();
                    $child_res = array();
                    foreach ($method_specification_master as $test) {
                        //                    echo "<br><pre>" . print_r($test, true) . "</pre>";
                        $all_tests[] = array(
                            'master_id' => $test->specification_master_id,
                            'child_id' => 0,
                            'specification_name' => $test->specification_name . " && " . $test->specification_description,
                            'specification_unit' => $test->short_name,
                            //                        'result' => $test->method_result,
                        );

                        $master_res[] = array(
                            'master_id' => $test->specification_master_id,
                            'child_id' => 0,
                            'specification_name' => $test->specification_name . " && " . $test->specification_description,
                            'specification_unit' => $test->short_name,
                            'result' => $test->method_result,
                        );

                        $specification_master_id = $test->specification_master_id;
                        $method_specification_child = $this->Client_specification_model->get_method_speci($specification_master_id, $version, $arc_inv_id, $isOldVersion, 0);
                        if (count($method_specification_child) >= 1) {

                            foreach ($method_specification_child as $ms) {
                                $all_tests[] = array(
                                    'master_id' => $ms->specification_master_id,
                                    'child_id' => $ms->child_specification_master_id,
                                    'specification_name' => $test->specification_name . " && " . $ms->specification_description,
                                    'specification_unit' => $ms->short_name,
                                    //                                'result' => $ms->method_result,
                                );
                                $child_res[] = array(
                                    'master_id' => $ms->specification_master_id,
                                    'child_id' => $ms->child_specification_master_id,
                                    'specification_name' => $test->specification_name . " && " . $ms->specification_description,
                                    'specification_unit' => $ms->short_name,
                                    'result' => $ms->method_result,
                                );
                            }
                            $all_results[$test_rec->t_id]['child'] = $child_res;
                        }
                    }
                    $all_results[$test_rec->t_id]['master'] = $master_res;
                    $all_results[$test_rec->t_id]['t_id'] = $test_rec->t_id;

                    $all_results[$test_rec->t_id]['arc_ref_no'] = $test_rec->arc_ref;
                    $all_results[$test_rec->t_id]['batch'] = $test_rec->batch_no;
                    $all_results[$test_rec->t_id]['expiry_date'] = $test_rec->expiry_date;
                    $all_results[$test_rec->t_id]['coa_sent_date'] = $test_rec->coa_sent_date;
                    $all_results[$test_rec->t_id]['product_name'] = $test_rec->cp_name . " " . $test_rec->strength . " " . $test_rec->short_name;
                    $all_results[$test_rec->t_id]['specification_id'] = $test_rec->specification_id;
                    $all_results[$test_rec->t_id]['count'] = (count($master_res) + count($child_res));
                }
            }

            $final_array = array_unique($all_tests, SORT_REGULAR);

            $return = array();
            if (!empty($all_tests)) {
                $return['status'] = "success";
                $return['message'] = "success";
                $return['array_data'] = json_encode($final_array);
                $return['all_data'] = json_encode($all_results);;
            } else {
                $return['status'] = "failed";
                $return['message'] = "No records found";
                $return['array_data'] = json_encode($final_array);
                $return['all_data'] = json_encode($all_results);
            }
            $header = ' <link href="' . WEBSITE_URL . '/css/sweetalert.css" rel="stylesheet" type="text/css"/>
                        <link href="' . WEBSITE_URL . '/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
                        <link href="' . WEBSITE_URL . '/fonts/font-awesome-4/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
                        <link href="' . WEBSITE_URL . '/css/AdminLTE.min.css" rel="stylesheet" type="text/css"/>
                        <link href="' . WEBSITE_URL . '/css/skin-blue.min.css" rel="stylesheet" type="text/css"/>
                        <link href="' . WEBSITE_URL . '/css/datepicker/bootstrap-datepicker3.css" rel="stylesheet" type="text/css"/>
                        <link href="' . WEBSITE_URL . '/css/datatable/dataTables.bootstrap.min.css" rel="stylesheet" type="text/css"/>
                        <link href="' . WEBSITE_URL . '/css/datatable/buttons.bootstrap.min.css" rel="stylesheet" type="text/css"/>';

            $header .= '<script>
                            var base_url = "' . WEBSITE_URL . '/";
                            var site_url = "' . WEBSITE_URL . '/";
                        </script>';

            $header .= '<script type="text/javascript" src="' . WEBSITE_URL . '/js/datepicker/date_time_automatic.js"></script>
                        <script type="text/javascript" src="' . WEBSITE_URL . '/js/jquery.js"></script>";';

            $header .= '<style>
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
                                content: "";
                                display: block;
                                position: fixed;
                                top: 0;
                                left: 0;
                                width: 100%;
                                height: 100%;
                                background-color: rgba(0,0,0,0.3);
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
                                content: "";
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
                                -moz-transition:    all 0.1s ease-in-out;
                                -ms-transition:     all 0.1s ease-in-out;
                                -o-transition:      all 0.1s ease-in-out;
                                transition:         all 0.1s ease-in-out;
                            }
                
                            .switch-field label:hover {
                                cursor: pointer;
                            }
                
                            .switch-field input:checked + label {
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
                        </style>';

            $footer = '<script src="' . WEBSITE_URL . '/js/jquery.js"></script>
                        <script src="' . WEBSITE_URL . '/js/validate.js"></script>
                        <script src="' . WEBSITE_URL . '/js/bootstrap.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/app.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datepicker/datepicker.js"></script>
                        <script src="' . WEBSITE_URL . '/js/sweetalert.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datepicker/bootstrap-datepicker.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/jquery.dataTables.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/dataTables.buttons.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/dataTables.bootstrap.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/buttons.bootstrap.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/buttons.flash.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/jszip.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/pdfmake.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/vfs_fonts.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/buttons.html5.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/buttons.print.js"></script>
                        <script type="text/javascript">
                        $(document).ready(function(){
                    is_table = 1;
                    $("#datatable").DataTable({
                        "scrollX": 2100,
                        dom: "lBfrtip",
                        "Sort": false,
                        "bDestroy": true,
                        "pageLength": -1,
                        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
                        buttons: [
                            {
                                extend: "copy",
                                filename: "' . $downloadFilename . '",

                            },
                            {
                                extend: "csv",
                                filename: "' . $downloadFilename . '",

                            },
                            {
                                extend: "excel",
                                filename: "' . $downloadFilename . '",

                            }
                        ]

                    });
                    $(".buttons-excel").click();
                    setTimeout(function() {
                        window.close();
                    }, 1500);
                    $(".loading").hide();
                    });
                    </script>';

            $table_start = "<html><head>" . $header . "</head><body>";
            $table_start .= '<table id="datatable" class="table table-bordered table-striped nowrap">';
            $return_thead = "<thead><tr>";

            $return_thead .= "<th>ID</th>";
            $return_thead .= "<th>Specification ID</th>";
            $return_thead .= "<th>Ref. No</th>";
            $return_thead .= "<th>product_name</th>";
            $return_thead .= "<th>batch</th>";
            $return_thead .= "<th>expiry_date</th>";
            $return_thead .= "<th>COA Date</th>";


            $found_array = array();
            foreach ($final_array as $column) {
                $column = (object)$column;
                $spe_columns = explode("&&", $column->specification_name);
                $return_thead .= "<th>" . $spe_columns[0] . "<br />" . $spe_columns[1] . " " . "</th>";
            }
            $return_thead .= "</tr></thead>";


            $return_tbody = "<tbody>";
            if (empty($all_results)) {
                // continue;
            }
            // echo "<pre>" . print_r($all_results, true) . "</pre>";
            foreach ($all_results as $key => $result1) {
                $totalCOAs++;
                $result = (object)$result1;
                $allRefs[] = array($result->arc_ref_no);

                $return_tbody .= "<tr>";
                $return_tbody .= "<td>" . $result->t_id . "</td>";
                $return_tbody .= "<td>" . $result->specification_id . "</td>";
                $return_tbody .= "<td>" . $result->arc_ref_no . "</td>";
                $return_tbody .= "<td>" . $result->product_name . "</td>";
                $return_tbody .= "<td>" . $result->batch . "</td>";
                $return_tbody .= "<td>" . $result->expiry_date . "</td>";
                $return_tbody .= "<td>" . date('d-M-Y', strtotime($result->coa_sent_date)) . "</td>";


                foreach ($final_array as $column) {
                    $column = (object)$column;


                    $master_found = $this->multi_array_search($result->master, array('master_id' => $column->master_id, 'child_id' => $column->child_id));
                    if (!empty($master_found)) {
                        foreach ($master_found as $found_id) {
                            $return_tbody .= "<td>" . $result1['master'][$found_id]['result'] . "</td>";
                        }
                    } else {
                        if (empty($result->child)) {
                            $return_tbody .= "<td> -- </td>";
                        } else {

                            $child_found = $this->multi_array_search($result->child, array('master_id' => $column->master_id, 'child_id' => $column->child_id));
                            if (!empty($child_found)) {
                                foreach ($child_found as $found_id) {
                                    $return_tbody .= "<td>" . $result1['child'][$found_id]['result'] . "</td>";
                                }
                            } else {
                                $return_tbody .= "<td> -- </td>";
                            }
                        }
                    }
                }
                $return_tbody .= "</tr>";
            }
            $return_tbody .= "</tbody>";
            $table_end = "</table>" . $footer . "</body></html>";

            $content = $table_start . $return_thead . $return_tbody . $table_end;

            $fp = fopen(WEBSITE_DIRECTORY . "/Yearly_Reports_" . $downloadYear1 . "/" . $filename . ".html", "wb");
            fwrite($fp, $content);
            fclose($fp);
            $log .= "\n Ends at..." . date('d-m-Y H:i:s');
            $fp = fopen(WEBSITE_DIRECTORY . "/Yearly_Reports_" . $downloadYear . "/0001log.txt", "a+");
            fwrite($fp, $log);
            fclose($fp);
        }
        $log = "\n Total COAs...." . $totalCOAs;
        $fp = fopen(WEBSITE_DIRECTORY . "/Yearly_Reports_" . $downloadYear . "/0001log.txt", "a+");
        fwrite($fp, $log);
        fclose($fp);

        $path = WEBSITE_DIRECTORY . "/Yearly_Reports_" . $downloadYear . "/arc_ref.csv";
        $fp = fopen($path, 'w'); // open in write only mode (write at the start of the file)

        // echo "<pre>".print_r($allRefs,true)."</pre>";

        foreach ($allRefs as $row) {
            fputcsv($fp, $row);
        }
        fclose($fp);

        $mainDir = 'Yearly_Reports_' . $downloadYear;
        exec("sudo chown -R " . $chowner . ":" . $chgroup . " " . $mainDir . " 2>&1", $output, $return_var);
    }

    function multi_array_search($array, $search)
    {

        // Create the result array
        $result = array();

        // Iterate over each array element
        foreach ($array as $key => $value) {

            // Iterate over each search condition
            foreach ($search as $k => $v) {

                // If the array element does not meet the search condition then continue to the next element
                if (!isset($value[$k]) || $value[$k] != $v) {
                    continue 2;
                }
            }

            // Add the array element's key to the result array
            $result[] = $key;
        }

        // Return the result array
        return $result;
    }

    function get_file_list()
    {
        // $downloadYear = "2022";
        $downloadYear = (date('Y') - 1);
        $dir = WEBSITE_DIRECTORY . '/Yearly_Reports_' . $downloadYear;
        if (file_exists($dir) && is_dir($dir)) {

            // Get the files of the directory as an array
            $scan_arr = scandir($dir);
            $files_arr = array_diff($scan_arr, array('.', '..'));
            // echo "<pre>"; print_r( $files_arr ); echo "</pre>";
            // Get each files of our directory with line break
            $file_index = 1;
            foreach ($files_arr as $file) {
                //Get the file path
                $file_path = $dir . "/" . $file;
                $newfile = str_replace(".php", ".html", $file_path);

                //                echo "<br />";
                rename($file_path, $newfile);
            }
            //            exit;
        }

        //        $thelist = "";
        //        echo $thelist;
        $files = [];
        $dir = WEBSITE_DIRECTORY . '/Yearly_Reports_' . $downloadYear;
        // Check if the directory exists
        if (file_exists($dir) && is_dir($dir)) {

            // Get the files of the directory as an array
            $scan_arr = scandir($dir);
            $files_arr = array_diff($scan_arr, array('.', '..'));
            // echo "<pre>"; print_r( $files_arr ); echo "</pre>";
            // Get each files of our directory with line break
            $file_index = 1;
            $fileTexts = "";
            $table = "<table style='border: 1px solid blak;'>";
            foreach ($files_arr as $file) {
                //Get the file path
                $file_path = $dir . "/" . $file;
                // Get the file extension
                $file_ext = pathinfo($file_path, PATHINFO_EXTENSION);
                if ($file_ext == "php") {
                    $file_parts = explode('-', $file);
                    $files[] = $file;
                    echo "<br /><br />$file_index... <a href='" . base_url('/Yearly_Reports_' . $downloadYear . '/' . $file) . "' target='_blank'>" . $file . "</a>";

                    $file_index++;
                } else {
                    if ($file != "0001log.txt") {
                        $fileTexts = "<a class='downloadFiles' href='" . base_url('/Yearly_Reports_' . $downloadYear . '/' . $file) . "' target='_blank'>" . $file . "</a>";
                        $fileTexts = str_replace(".html", ".csv", $fileTexts);
                        $table = $table . "<tr><td>" . $fileTexts . "</td></tr>";
                        //                        echo "<br /><br />$file_index... <a href='" . base_url('/Yearly_Reports_' . $downloadYear . '/' . $file) . "' target='_blank'>" . $file . "</a>";
                        $file_index++;
                    }
                }
            }
            $table .= "</table>";
            $header = $this->downloadHeader();
            $table_start = "<html><head>" . $header . "</head><body>";
            $table_start .= $table;
            $footer = $this->downloadFooter();
            $table_start .= $footer . "</body></html>";
            echo $table_start;

            //            echo "<pre>" . print_r($files, true) . "</pre>";
        } else {
            echo "Dorectory does not exists";
        }
    }

    function downloadHeader()
    {
        return $header = ' <link href="' . WEBSITE_URL . '/css/sweetalert.css" rel="stylesheet" type="text/css"/>
                        <link href="' . WEBSITE_URL . '/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
                        <link href="' . WEBSITE_URL . '/fonts/font-awesome-4/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
                        <link href="' . WEBSITE_URL . '/css/AdminLTE.min.css" rel="stylesheet" type="text/css"/>
                        <link href="' . WEBSITE_URL . '/css/skin-blue.min.css" rel="stylesheet" type="text/css"/>
                        <link href="' . WEBSITE_URL . '/css/datepicker/bootstrap-datepicker3.css" rel="stylesheet" type="text/css"/>
                        <link href="' . WEBSITE_URL . '/css/datatable/dataTables.bootstrap.min.css" rel="stylesheet" type="text/css"/>
                        <link href="' . WEBSITE_URL . '/css/datatable/buttons.bootstrap.min.css" rel="stylesheet" type="text/css"/>';

        $header .= '<script>
                            var base_url = "' . WEBSITE_URL . '/";
                            var site_url = "' . WEBSITE_URL . '/";
                        </script>';

        $header .= '<script type="text/javascript" src="' . WEBSITE_URL . '/js/datepicker/date_time_automatic.js"></script>
                        <script type="text/javascript" src="' . WEBSITE_URL . '/js/jquery.js"></script>";';

        $header .= '<style>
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
                                content: "";
                                display: block;
                                position: fixed;
                                top: 0;
                                left: 0;
                                width: 100%;
                                height: 100%;
                                background-color: rgba(0,0,0,0.3);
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
                                content: "";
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
                                -moz-transition:    all 0.1s ease-in-out;
                                -ms-transition:     all 0.1s ease-in-out;
                                -o-transition:      all 0.1s ease-in-out;
                                transition:         all 0.1s ease-in-out;
                            }
                
                            .switch-field label:hover {
                                cursor: pointer;
                            }
                
                            .switch-field input:checked + label {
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
                        </style>';
    }

    function downloadFooter()
    {

        return $footer = '<script src="' . WEBSITE_URL . '/js/jquery.js"></script>
                        <script src="' . WEBSITE_URL . '/js/validate.js"></script>
                        <script src="' . WEBSITE_URL . '/js/bootstrap.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/app.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datepicker/datepicker.js"></script>
                        <script src="' . WEBSITE_URL . '/js/sweetalert.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datepicker/bootstrap-datepicker.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/jquery.dataTables.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/dataTables.buttons.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/dataTables.bootstrap.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/buttons.bootstrap.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/buttons.flash.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/jszip.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/pdfmake.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/vfs_fonts.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/buttons.html5.min.js"></script>
                        <script src="' . WEBSITE_URL . '/js/datatable/buttons.print.js"></script>
                        <script type="text/javascript">
                        $(document).ready(function(){
                  
                            $(".downloadFiles").each(function(i, obj) {
                                setTimeout(function(){
                                    $(obj).trigger("click");
                                }, 1000);
                            });
                    $(".buttons-excel").click();
                    $(".loading").hide();
                        
                    });
                    </script>';
    }

    public
    function update_is_invoiced()
    {

        $start_date = (date('Y') - 1) . "-01-01";
        $end_date = (date('Y') - 1) . "-12-31";

        $sql = "SELECT * FROM `" . DATABASENAME . "`.`arc_inventories` WHERE (`is_delete` = 0) AND (`coa_sent_date` >= '$start_date') AND (`coa_sent_date` <= '$end_date')
                                             AND (`is_invoiced` = 0) ORDER BY `id`;";

        $res = $this->db->query($sql);


        echo $start_date . "......" . $end_date . "<br />" . $sql;
        //        echo "<pre>" . print_r($res->result(), true) . "</pre>";
        $rec_index = 1;
        foreach ($res->result() as $rec) {
            echo "<br /> $rec_index.." . $update_query = "update  `" . DATABASENAME . "`.`arc_inventories` set is_invoiced = 1, `updated` = '$rec->updated' where `id` = $rec->id";
            //            $this->db->query($update_query);
            $rec_index++;
            //2021-01-07 14:29:21
            //2021-01-07 14:29:21
        }
    }


    function send_test_email()
    {
        $this->load->library('email');

        $data['emails'] = [];
        $data['checklogin'] = "false";


        $this->load->library('email');

        // $this->email->initialize(array(
        //     'smtp_host' => SMTP_MAIL_HOST,
        //     'smtp_port' => SMTP_MAIL_PORT,
        //     'smtp_user' => SMTP_MAIL_USERNAME,
        //     '_smtp_auth' => TRUE,
        //     'smtp_pass' => SMTP_MAIL_PASSWORD,
        //     'smtp_crypto' => SMTP_MAIL_CRYPTO,
        //     'protocol' => SMTP_MAIL_PROTOCOL,
        //     'mailtype' => "html",
        //     'send_multipart' => FALSE,
        //     'charset' =>  'utf-8',
        //     'wordwrap' =>  TRUE,          
        // ));

        $this->email->initialize(array(
            'protocol' => SMTP_MAIL_PROTOCOL,
            'smtp_host' => SMTP_MAIL_HOST,
            'smtp_port' => SMTP_MAIL_PORT,
            'smtp_user' => SMTP_MAIL_USERNAME,
            'smtp_pass' => SMTP_MAIL_PASSWORD,
            'smtp_crypto' => SMTP_MAIL_CRYPTO,
            'smtp_timeout' => SMTP_MAIL_TIMEOUT,
            'crlf' => SMTP_MAIL_CRLF,
            'newline' => SMTP_MAIL_NEW_LINE
        ));

        $from_email = FROM_EMAIL;
        $to_email = SYSTEM_DEVELOPER;


        $email_subject = " test email ";

        $email_subject .= date('d-M-Y');
        $email_content = "Hello This is test email";
        $email_content .= "\r\n sent at " . date('d-M-Y H:i:s');

        $this->email->from($from_email, PRODUCT_DISPLAY_NAME);
        $this->email->to($to_email);
        $this->email->subject($email_subject);
        $this->email->message($email_content);

        $this->email->send(FALSE);

        echo $this->email->print_debugger();
        exit;
        if ($this->email->send()) {
            $data['emails'][] = "Email sent for <br> " . $email_subject . " <br> " . $email_content;
        } else {
            $this->email->print_debugger();
            $data['emails'][] = "Email could not be sent <br> " . $email_subject . " <br> " . $email_content;
        }

        $this->layouts->view("email_form", array(), $data, false);
    }
}
