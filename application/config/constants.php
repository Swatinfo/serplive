<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Display Debug backtrace
|--------------------------------------------------------------------------
|
| If set to TRUE, a backtrace will be displayed along with php errors. If
| error_reporting is disabled, the backtrace will not display, regardless
| of this setting
|
*/

$siteUrlAddress = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == "on") ? "https" : "http");
$siteUrlAddress .= "://" . @$_SERVER['HTTP_HOST'];
$siteUrlAddress .= str_replace(basename($_SERVER['SCRIPT_NAME']), "", $_SERVER['SCRIPT_NAME']);

defined('THEME_1_COLOR') or define('THEME_1_COLOR', '#023E8A');
defined('THEME_2_COLOR') or define('THEME_2_COLOR', '#212A37');
defined('THEME_3_COLOR') or define('THEME_3_COLOR', '#4F5B62');
defined('THEME_4_COLOR') or define('THEME_4_COLOR', '#132754');
defined('THEME_5_COLOR') or define('THEME_5_COLOR', '#0096C7');
defined('THEME_WHITE_COLOR') or define('THEME_WHITE_COLOR', '#ffffff');

defined('REFERENCE_PREFIX') or define('REFERENCE_PREFIX', 'SLL');
defined('PRODUCT_NAME') or define('PRODUCT_NAME', 'SERP');
defined('INSTRUMENT_SERIES') or define('INSTRUMENT_SERIES', 'SLLE');
defined('STOCK_SERIES') or define('STOCK_SERIES', 'SLL');
defined('PRODUCT_DISPLAY_NAME') or define('PRODUCT_DISPLAY_NAME', 'Shriji Enterprise System');
defined('FULL_SERVER_NAME_INFO') or define('FULL_SERVER_NAME_INFO', 'www.shrijilogistics.com');
defined('WEBSITE_URL_PRINT') or define('WEBSITE_URL_PRINT', 'www.shrijilogistics.com');
defined('SERVER_NAME_INFO') or define('SERVER_NAME_INFO', 'shrijilogistics.com');
defined('SHOW_DEBUG_BACKTRACE') or define('SHOW_DEBUG_BACKTRACE', TRUE);
defined('WEBSITE_URL') or define('WEBSITE_URL', $siteUrlAddress);
// defined('DATABASENAME') OR define('DATABASENAME', 'updates_lims');

// defined('DATABASEHOST') or define('DATABASEHOST', '139.59.71.159');
defined('DATABASEHOST') or define('DATABASEHOST', 'localhost');
defined('DATABASENAME') or define('DATABASENAME', 'serp_shriji');
defined('DATABASEUSERNAME') or define('DATABASEUSERNAME', 'serp_shriji');
defined('DATABASEPASSWORD') or define('DATABASEPASSWORD', 'OklZpn2JTmoM5gLw%7854@2020');
defined('WEBSITE_DIRECTORY') or define('WEBSITE_DIRECTORY', '/home/admin/web/serp.shrijilogistics.com/public_html');
defined('FROM_EMAIL') or define('FROM_EMAIL', 'operations@' . SERVER_NAME_INFO);
defined('SYSTEM_DEVELOPER') or define('SYSTEM_DEVELOPER', 'mailmeonparsana@gmail.com');
defined('QA_EMAIL') or define('QA_EMAIL', 'qa@' . SERVER_NAME_INFO);
defined('QC_EMAIL') or define('QC_EMAIL', 'qc@' . SERVER_NAME_INFO);
defined('INVENTORY_EMAIL') or define('INVENTORY_EMAIL', 'inventory@' . SERVER_NAME_INFO);
defined('ANALYST_EMAIL') or define('ANALYST_EMAIL', 'analyst@' . SERVER_NAME_INFO);
// defined('OTHER_MUST_EMAIL') or define('OTHER_MUST_EMAIL', 'kpipaliya@' . SERVER_NAME_INFO );
defined('OTHER_MUST_EMAIL') or define('OTHER_MUST_EMAIL', 'operations@shrijilogistics.com');
if (!defined('MAIN_BACKUP_SERVER_URL'))
    define('MAIN_BACKUP_SERVER_URL', '/home/admin/web/serp.shrijilogistics.com/public_html');
if (!defined('MAIN_BACKUP_DIRECTORY_URL'))
    define('MAIN_BACKUP_DIRECTORY_URL', '/home/admin/web/serp.shrijilogistics.com/public_html');

defined('SMTP_MAIL_PROTOCOL') or define('SMTP_MAIL_PROTOCOL', 'smtp');
defined('SMTP_MAIL_HOST') or define('SMTP_MAIL_HOST', 'smtp.gmail.com');
defined('SMTP_MAIL_PORT') or define('SMTP_MAIL_PORT', '587');
defined('SMTP_MAIL_USERNAME') or define('SMTP_MAIL_USERNAME', 'operations@shrijilogistics.com');
defined('SMTP_MAIL_PASSWORD') or define('SMTP_MAIL_PASSWORD', 'matg jued cchw kkbj');
defined('SMTP_MAIL_CRYPTO') or define('SMTP_MAIL_CRYPTO', 'tls');
defined('SMTP_MAIL_TIMEOUT') or define('SMTP_MAIL_TIMEOUT', '60');
defined('SMTP_MAIL_CRLF') or define('SMTP_MAIL_CRLF', "\r\n");
defined('SMTP_MAIL_NEW_LINE') or define('SMTP_MAIL_NEW_LINE', "\r\n");


defined('GMP_CERTIFICATE') or define('GMP_CERTIFICATE', '');

/*
|--------------------------------------------------------------------------
| File and Directory Modes
|--------------------------------------------------------------------------
|
| These prefs are used when checking and setting modes when working
| with the file system.  The defaults are fine on servers with proper
| security, but you may wish (or even need) to change the values in
| certain environments (Apache running a separate process for each
| user, PHP under CGI with Apache suEXEC, etc.).  Octal values should
| always be used to set the mode correctly.
|
*/
defined('FILE_READ_MODE')  or define('FILE_READ_MODE', 0644);
defined('FILE_WRITE_MODE') or define('FILE_WRITE_MODE', 0666);
defined('DIR_READ_MODE')   or define('DIR_READ_MODE', 0755);
defined('DIR_WRITE_MODE')  or define('DIR_WRITE_MODE', 0755);

/*
|--------------------------------------------------------------------------
| File Stream Modes
|--------------------------------------------------------------------------
|
| These modes are used when working with fopen()/popen()
|
*/
defined('FOPEN_READ')                           or define('FOPEN_READ', 'rb');
defined('FOPEN_READ_WRITE')                     or define('FOPEN_READ_WRITE', 'r+b');
defined('FOPEN_WRITE_CREATE_DESTRUCTIVE')       or define('FOPEN_WRITE_CREATE_DESTRUCTIVE', 'wb'); // truncates existing file data, use with care
defined('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE')  or define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE', 'w+b'); // truncates existing file data, use with care
defined('FOPEN_WRITE_CREATE')                   or define('FOPEN_WRITE_CREATE', 'ab');
defined('FOPEN_READ_WRITE_CREATE')              or define('FOPEN_READ_WRITE_CREATE', 'a+b');
defined('FOPEN_WRITE_CREATE_STRICT')            or define('FOPEN_WRITE_CREATE_STRICT', 'xb');
defined('FOPEN_READ_WRITE_CREATE_STRICT')       or define('FOPEN_READ_WRITE_CREATE_STRICT', 'x+b');

/*
|--------------------------------------------------------------------------
| Exit Status Codes
|--------------------------------------------------------------------------
|
| Used to indicate the conditions under which the script is exit()ing.
| While there is no universal standard for error codes, there are some
| broad conventions.  Three such conventions are mentioned below, for
| those who wish to make use of them.  The CodeIgniter defaults were
| chosen for the least overlap with these conventions, while still
| leaving room for others to be defined in future versions and user
| applications.
|
| The three main conventions used for determining exit status codes
| are as follows:
|
|    Standard C/C++ Library (stdlibc):
|       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
|       (This link also contains other GNU-specific conventions)
|    BSD sysexits.h:
|       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
|    Bash scripting:
|       http://tldp.org/LDP/abs/html/exitcodes.html
|
*/
defined('EXIT_SUCCESS')        or define('EXIT_SUCCESS', 0); // no errors
defined('EXIT_ERROR')          or define('EXIT_ERROR', 1); // generic error
defined('EXIT_CONFIG')         or define('EXIT_CONFIG', 3); // configuration error
defined('EXIT_UNKNOWN_FILE')   or define('EXIT_UNKNOWN_FILE', 4); // file not found
defined('EXIT_UNKNOWN_CLASS')  or define('EXIT_UNKNOWN_CLASS', 5); // unknown class
defined('EXIT_UNKNOWN_METHOD') or define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT')     or define('EXIT_USER_INPUT', 7); // invalid user input
defined('EXIT_DATABASE')       or define('EXIT_DATABASE', 8); // database error
defined('EXIT__AUTO_MIN')      or define('EXIT__AUTO_MIN', 9); // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX')      or define('EXIT__AUTO_MAX', 125); // highest automatically-assigned error code
