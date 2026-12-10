<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'libraries/MX/Loader.php';

class MY_Loader extends MX_Loader {
    protected function _ci_object_to_array($object) {
        return is_object($object) ? get_object_vars($object) : $object;
    }
}