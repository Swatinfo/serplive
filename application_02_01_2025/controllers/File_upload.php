<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
include_once 'Secure_area.php';

class File_upload extends Secure_area {

    function __construct() {
        parent::__construct();

        if (!$this->Welcomemodel->is_logged_in()) {
            redirect('welcome');
        }
    }

    public function index() {
//        print_r($_FILES['file']);
//        print_r($allpost);
        $id = $this->session->userdata('id');
        $username = $this->session->userdata('username');

        $tmp_nm = $_FILES['files']['tmp_name'];
        $file_nm = basename($_FILES['files']['name']);
        $target_dir = "uploads/dp/";
        if (!is_dir($target_dir)): mkdir($target_dir, 0777);
        endif;
        $ext = substr($file_nm, strrpos($file_nm, '.') + 1);
        $ext = strtolower($ext);
        $target_file = $target_dir . $id . '.' . $ext;
        $file_size = $_FILES["files"]["size"];

        if (move_uploaded_file($tmp_nm, $target_file)) {
//            $a = $this->thumbnail($target_file, $target_file, 60);

            $source_path = $_SERVER['DOCUMENT_ROOT'] . $target_file;
            $target_path = $_SERVER['DOCUMENT_ROOT'] . $target_dir;
            $config_manip = array(
                'image_library' => 'gd2',
                'source_image' => $source_path,
                'new_image' => $target_path,
                'maintain_ratio' => TRUE,
//                'create_thumb' => TRUE,
//                'thumb_marker' => '_thumb',
                'width' => 400,
                'height' => 400
            );
            $this->load->library('image_lib', $config_manip);
            if (!$this->image_lib->resize()) {
                echo $this->image_lib->display_errors();
            }
            // clear //
            $this->image_lib->clear();


            $image = array(
                'image' => $target_file,
            );

            $this->Welcomemodel->file_upload($id, $image);
        } else {
            return 'error';
        }
    }

//    function thumbnail($source_url, $destination_url, $quality) {
//
//        $info = getimagesize($source_url);
//
//        if ($info['mime'] == 'image/jpeg') {
//            $image = imagecreatefromjpeg($source_url);
//        } elseif ($info['mime'] == 'image/gif') {
//            $image = imagecreatefromgif($source_url);
//        } elseif ($info['mime'] == 'image/png') {
//            $image = imagecreatefrompng($source_url);
//        } elseif ($info['mime'] == 'image/jpg') {
//            $image = imagecreatefromjpg($source_url);
//        }
//        imagejpeg($image, $destination_url, $quality);
//        return $destination_url;
//    }

}