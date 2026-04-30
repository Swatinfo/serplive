<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/*
  | -------------------------------------------------------------------
  | AUTO-LOADER
  | -------------------------------------------------------------------
  | This file specifies which systems should be loaded by default.
  |
  | In order to keep the framework as light-weight as possible only the
  | absolute minimal resources are loaded by default. For example,
  | the database is not connected to automatically since no assumption
  | is made regarding whether you intend to use it.  This file lets
  | you globally define which systems you would like loaded with every
  | request.
  |
  | -------------------------------------------------------------------
  | Instructions
  | -------------------------------------------------------------------
  |
  | These are the things you can load automatically:
  |
  | 1. Packages
  | 2. Libraries
  | 3. Drivers
  | 4. Helper files
  | 5. Custom config files
  | 6. Language files
  | 7. Models
  |
 */

/*
  | -------------------------------------------------------------------
  |  Auto-load Packages
  | -------------------------------------------------------------------
  | Prototype:
  |
  |  $autoload['packages'] = array(APPPATH.'third_party', '/usr/local/shared');
  |
 */

$autoload['packages'] = array();


/*
  | -------------------------------------------------------------------
  |  Auto-load Libraries
  | -------------------------------------------------------------------
  | These are the classes located in system/libraries/ or your
  | application/libraries/ directory, with the addition of the
  | 'database' library, which is somewhat of a special case.
  |
  | Prototype:
  |
  |	$autoload['libraries'] = array('database', 'email', 'session');
  |
  | You can also supply an alternative library name to be assigned
  | in the controller:
  |
  |	$autoload['libraries'] = array('user_agent' => 'ua');
 */
//$autoload['libraries'] = array();

$autoload['libraries'] = array('database', 'form_validation', 'session', 'user_agent', 'Layouts', 'email', 'pdf_coa', 'pdf_worksheet', 'pdf_master_specification', 'pdf_arclog', 'Barcode', 'ckeditor', 'ckfinder','ciqrcode');


/*
  | -------------------------------------------------------------------
  |  Auto-load Helper Files
  | -------------------------------------------------------------------
  | Prototype:
  |
  |	$autoload['helper'] = array('url', 'file');
 */

$autoload['helper'] = array('form', 'url', 'text', 'html', 'download', 'cookie', 'file');


/*
  | -------------------------------------------------------------------
  |  Auto-load Config files
  | -------------------------------------------------------------------
  | Prototype:
  |
  |	$autoload['config'] = array('config1', 'config2');
  |
  | NOTE: This item is intended for use ONLY if you have created custom
  | config files.  Otherwise, leave it blank.
  |
 */

$autoload['config'] = array();


/*
  | -------------------------------------------------------------------
  |  Auto-load Language files
  | -------------------------------------------------------------------
  | Prototype:
  |
  |	$autoload['language'] = array('lang1', 'lang2');
  |
  | NOTE: Do not include the "_lang" part of your file.  For example
  | "codeigniter_lang.php" would be referenced as array('codeigniter');
  |
 */


$autoload['language'] = array('common', 'config', 'error', 'items', 'welcome');


/*
  | -------------------------------------------------------------------
  |  Auto-load Models
  | -------------------------------------------------------------------
  | Prototype:
  |
  |	$autoload['model'] = array('first_model', 'second_model');
  |
  | You can also supply an alternative model name to be assigned
  | in the controller:
  |
  |	$autoload['model'] = array('first_model' => 'first');
 */

$autoload['model'] = array(
    'Welcomemodel',
    'Dashbord',
    'auth_model',
    'Groups_model',
    'Users_model',
    'Plan_masters_model',
    'Status_masters_model',
    'Suppliers_model',
    'Clients_model',
    'Unit_masters_model',
    'Partners_model',
    'Locations_model',
    'Material_types_model',
    'Client_products_model',
    'Product_model',
    'Testing_tracker_model',
    'Client_specification_model',
    'Test_review_model',
    'pdf_model',
    'Maintenance_model',
    'Company_masters_model',
    'Document_records_model',
    'Departments_model',
    'Training_model',
    'Kpi_model',
    'Incident_model',
    'Oos_model',
    'Report_model',
    'Client_specification_model_new',
    'Client_specification_model_new_pdf',
    'Capa_model',
    'Deviation_model',
    'Change_control_model'
);


/* End of file autoload.php */
/* Location: ./application/config/autoload.php */
