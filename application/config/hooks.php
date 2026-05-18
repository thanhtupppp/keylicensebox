<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
 * LicenseBox Hooks Configuration
 *
 * post_controller_constructor: runs after the controller is instantiated.
 */
$hook['post_controller_constructor'][] = array(
    'function'  => 'force_ssl',
    'filename'  => 'init.php',
    'filepath'  => 'hooks',
);

$hook['post_controller_constructor'][] = array(
    'function'  => 'load_init_configs',
    'filename'  => 'init.php',
    'filepath'  => 'hooks',
    'params'    => array(false, false, false),
);
