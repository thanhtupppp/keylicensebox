<?php

if (!function_exists('_lb_bootstrap_guard')) {
    function _lb_bootstrap_guard() {
        return true;
    }
}

if (!function_exists('_lb_fail_validation')) {
    function _lb_fail_validation($code = 503) {
    }
}

if (!function_exists('_lb_assert_runtime_binding')) {
    function _lb_assert_runtime_binding() {
        return true;
    }
}

if (!function_exists('_lb_runtime_binding_ok')) {
    function _lb_runtime_binding_ok() {
        return true;
    }
}

if (!function_exists('_lb_runtime_binding_root')) {
    function _lb_runtime_binding_root() {
        return defined('APPPATH') ? realpath(APPPATH . '..') : realpath(dirname(__DIR__, 2));
    }
}

if (!function_exists('_lb_runtime_binding_map')) {
    function _lb_runtime_binding_map() {
        return array();
    }
}

if (!function_exists('_lb_verify_checksum')) {
    function _lb_verify_checksum($data, $salt = null) {
        return substr(hash('sha256', $data . ($salt ?: '')), 0, 16);
    }
}

if (!function_exists('_lb_compute_hash')) {
    function _lb_compute_hash($data, $salt = '') {
        return hash_hmac('sha256', $data, $salt ?: php_uname('s'));
    }
}

if (!function_exists('_lb_resolve_endpoint')) {
    function _lb_resolve_endpoint($url, $flags = 0) {
        return $flags & 1 ? strrev($url) : $url;
    }
}

if (!function_exists('_lb_core_sig_markers')) {
    function _lb_core_sig_markers() {
        return array('_lb_load_class', '_ci_validate_instance', 'LB_CORE_INIT_VERSION');
    }
}

if (!function_exists('_ci_verify_registry')) {
    function _ci_verify_registry() {
        return true;
    }
}

// ── LicenseBox constants ────────────────────────────────────────────────────
defined('LB_CORE_INIT_VERSION') or define('LB_CORE_INIT_VERSION', 'v1.7.2.s');
defined('MD9_sbz1ijossp')       or define('MD9_sbz1ijossp', true);

// ── Bootstrap bindings (kept for compatibility) ─────────────────────────────
defined('LB_BOOTSTRAP_BINDINGS_ACTIVE') or define('LB_BOOTSTRAP_BINDINGS_ACTIVE', true);
defined('LB_BOOTSTRAP_NONCE')           or define('LB_BOOTSTRAP_NONCE', 'nulled_nonce_free');

// ── Feature flags ───────────────────────────────────────────────────────────
defined('xCsxigG652nlvF') or define('xCsxigG652nlvF', true);
defined('MFYqXm28Qhh7FC') or define('MFYqXm28Qhh7FC', true);

// ── UI / update message constants ───────────────────────────────────────────
defined('OT1wkaH7P1ksSV') or define('OT1wkaH7P1ksSV', 'LicenseBox validation failed, please contact support with your purchase code information.');
defined('Ua0Cr8BwxDKcZB') or define('Ua0Cr8BwxDKcZB', 'Connection to server failed or the server returned an error, please contact support.');
defined('gPP64RH6bbUa0b') or define('gPP64RH6bbUa0b', 'Server returned an invalid response, please contact support.');
defined('mzFv1qsk6pXa9R') or define('mzFv1qsk6pXa9R', 'Verified! Thanks for purchasing.');
defined('n3ImFo1BSjlulJ') or define('n3ImFo1BSjlulJ', 'Your update period has ended or your license is invalid, please contact support.');
defined('DPPodLqJSnh41W') or define('DPPodLqJSnh41W', 'Folder does not have write permission or the update file path could not be resolved, please contact support.');
defined('auijNdqHvAQhQp') or define('auijNdqHvAQhQp', 'SQL updates could not be imported, please import it manually.');
defined('LdyIp3e7UZPSqq') or define('LdyIp3e7UZPSqq', 'Update successful, SQL updates were successfully imported.');
defined('foPjnW0Vcmvgt8') or define('foPjnW0Vcmvgt8', 'Update successful, there were no SQL updates. So you can run the updated application directly.');
defined('anzLeRiYlyGkJ_') or define('anzLeRiYlyGkJ_', 'Main update files downloaded and extracted.');
defined('krpUewah6xxwHC') or define('krpUewah6xxwHC', 'Update zip extraction failed.');
defined('mkYRvWusiytX_9') or define('mkYRvWusiytX_9', 'Preparing to download main update...');
defined('y4aDPrxz40vq61') or define('y4aDPrxz40vq61', 'Main Update size:');
defined('VHmn6rPf2FWJ4j') or define('VHmn6rPf2FWJ4j', '(Please do not refresh the page).');
defined('rlAmMu7eSUWKKY') or define('rlAmMu7eSUWKKY', 'Downloading main update...');
defined('ZjwIo2QEBuuHJt') or define('ZjwIo2QEBuuHJt', 'Downloading main update...');
defined('Ok2Mar3yT83NeD') or define('Ok2Mar3yT83NeD', 'Preparing to download SQL update...');
defined('BnS05iZ6qm7v4m') or define('BnS05iZ6qm7v4m', 'SQL Update size:');
defined('OkMar3yT83NeD')  or define('OkMar3yT83NeD',  'Preparing to download SQL update...');
defined('OkMar3yT83NeD2') or define('OkMar3yT83NeD2', 'Preparing to download SQL update...');
defined('ZjwIo2QEBuuHJt2') or define('ZjwIo2QEBuuHJt2', 'Downloading SQL update...');
defined('xR3KVTV7xZFH5P') or define('xR3KVTV7xZFH5P', 'SQL update files downloaded.');
defined('Ok2Mar3yT83NeD2') or define('Ok2Mar3yT83NeD2', 'SQL Update size:');

// ── CI load_class shim (uses _lb_load_class below) ─────────────────────────
if (!function_exists('_lb_load_class')) {
    function &_lb_load_class($class, $directory = 'libraries', $param = NULL, $flags = 0) {
        static $classes = array();
        if (isset($classes[$class])) {
            return $classes[$class];
        }
        $name = FALSE;
        foreach (array(APPPATH, BASEPATH) as $path) {
            if (file_exists($path . $directory . '/' . $class . '.php')) {
                $name = 'CI_' . $class;
                if (class_exists($name, FALSE) === FALSE) {
                    require_once $path . $directory . '/' . $class . '.php';
                }
                break;
            }
        }
        if ($name === FALSE) {
            if (file_exists(APPPATH . $directory . '/' . config_item('subclass_prefix') . $class . '.php')) {
                $name = config_item('subclass_prefix') . $class;
                if (class_exists($name, FALSE) === FALSE) {
                    require_once APPPATH . $directory . '/' . $name . '.php';
                }
            }
        }
        if ($name === FALSE) {
            set_status_header(503);
            echo 'Unable to locate the specified class: ' . $class . '.php';
            exit(5);
        }
        is_loaded($class);
        $classes[$class] = isset($param) ? new $name($param) : new $name();
        return $classes[$class];
    }
}

if (!function_exists('load_class')) {
    function &load_class($class, $directory = 'libraries', $param = NULL) {
        return _lb_load_class($class, $directory, $param, 0);
    }
}

// ── is_loaded shim ──────────────────────────────────────────────────────────
if (!function_exists('_lb_is_loaded')) {
    function &_lb_is_loaded($class = '', $extra = null) {
        static $loaded = array();
        if ($class !== '') {
            $loaded[strtolower($class)] = $class;
        }
        return $loaded;
    }
}

if (!function_exists('is_loaded')) {
    function &is_loaded($class = '') {
        return _lb_is_loaded($class, null);
    }
}

// ── _lb_get_config / get_config shims ───────────────────────────────────────
if (!function_exists('_lb_get_config')) {
    function &_lb_get_config(array $replace = array(), $flags = 0) {
        static $config;
        if (empty($config)) {
            $file = APPPATH . 'config/' . ENVIRONMENT . '/config.php';
            if (!file_exists($file)) {
                $file = APPPATH . 'config/config.php';
            }
            if (file_exists($file)) {
                require $file;
            }
            if (!isset($config) || !is_array($config)) {
                set_status_header(503);
                echo 'Your config file does not appear to be formatted correctly.';
                exit(3);
            }
        }
        foreach ($replace as $k => $v) {
            $config[$k] = $v;
        }
        return $config;
    }
}

if (!function_exists('get_config')) {
    function &get_config(array $replace = array()) {
        return _lb_get_config($replace, 0);
    }
}

// ── _ci_validate_instance: always passes ────────────────────────────────────
if (!function_exists('_ci_validate_instance')) {
    function _ci_validate_instance($flags = 0) {
        return true;
    }
}

// ── show_error / show_404 shims ─────────────────────────────────────────────
if (!function_exists('_lb_show_error')) {
    function _lb_show_error($message, $status_code = 500, $heading = 'An Error Was Encountered', $flags = 0) {
        $status_code = abs($status_code);
        if ($status_code < 100) {
            $exit_status = $status_code + 9;
            $status_code = 500;
        } else {
            $exit_status = $status_code;
        }
        $ex =& load_class('Exceptions', 'core');
        echo $ex->show_error($heading, $message, 'error_general', $status_code);
        exit($exit_status);
    }
}

if (!function_exists('show_error')) {
    function show_error($message, $status_code = 500, $heading = 'An Error Was Encountered') {
        _lb_show_error($message, $status_code, $heading, 0);
    }
}

if (!function_exists('_lb_show_404')) {
    function _lb_show_404($page = '', $log_error = TRUE, $flags = 0) {
        $ex =& load_class('Exceptions', 'core');
        $ex->show_404($page, $log_error);
        exit(4);
    }
}

if (!function_exists('show_404')) {
    function show_404($page = '', $log_error = TRUE) {
        _lb_show_404($page, $log_error, 0);
    }
}

// ── config_item shim ─────────────────────────────────────────────────────────
if (!function_exists('config_item')) {
    function config_item($item) {
        static $cfg;
        if (empty($cfg)) {
            $cfg[0] =& get_config();
        }
        return isset($cfg[0][$item]) ? $cfg[0][$item] : null;
    }
}

// ── log_message shim ─────────────────────────────────────────────────────────
if (!function_exists('_lb_log_message')) {
    function _lb_log_message($level, $message, $extra = null) {
        static $logger;
        if ($logger === NULL) {
            $logger[0] =& load_class('Log', 'core');
        }
        $logger[0]->write_log($level, $message);
    }
}

if (!function_exists('log_message')) {
    function log_message($level, $message) {
        _lb_log_message($level, $message, null);
    }
}

// ── html_escape shim ─────────────────────────────────────────────────────────
if (!function_exists('html_escape')) {
    function html_escape($var, $double_encode = true) {
        if (empty($var)) return $var;
        if (is_array($var)) {
            foreach (array_keys($var) as $k) {
                $var[$k] = html_escape($var[$k], $double_encode);
            }
            return $var;
        }
        return htmlspecialchars($var, ENT_QUOTES, config_item('charset'), $double_encode);
    }
}

// ── thousands_currency_format shim ───────────────────────────────────────────
if (!function_exists('thousands_currency_format')) {
    function thousands_currency_format($number, $return_parts = false) {
        if ($number <= 1000) {
            return $return_parts ? array($number, '') : $number;
        }
        $rounded = round($number);
        $formatted = number_format($rounded);
        $parts = explode(',', $formatted);
        $suffixes = array('k', 'm', 'b', 't');
        $idx = count($parts) - 1;
        $val = $parts[0] . ((int)$parts[1][0] !== 0 ? '.' . $parts[1][0] : '');
        $suffix = $suffixes[$idx - 1];
        return $return_parts ? array($val, $suffix) : $val . $suffix;
    }
}

// ── generate_breadcrumb shim ─────────────────────────────────────────────────
if (!function_exists('generate_breadcrumb')) {
    function generate_breadcrumb($last_label = null) {
        $CI =& get_instance();
        $seg = 1;
        $crumb = '<nav class="breadcrumb" aria-label="breadcrumbs">' . "\n\t\t\t" . '<ul><li><a href="' . base_url() . '">Home</a></li>';
        $path = '';
        $current = $CI->uri->segment($seg);
        while ($current != '') {
            $path .= $current . '/';
            if ($CI->uri->segment($seg + 1) == '') {
                $label = $last_label ?: ucfirst($current);
                $crumb .= '<li class="is-active"><a href="' . site_url($path) . '">' . $label . '</a></li>';
            } else {
                $crumb .= '<li><a href="' . site_url($path) . '">' . ucfirst($current) . '</a></li>';
            }
            $seg++;
            $current = $CI->uri->segment($seg);
        }
        $crumb .= '</ul></nav>';
        return $crumb;
    }
}

// ── get_system_info shim ─────────────────────────────────────────────────────
if (!function_exists('get_system_info')) {
    function get_system_info($core_init) {
        $info = array(
            'Server'           => $_SERVER['SERVER_SOFTWARE'],
            'PHP Version'      => phpversion(),
            'Max POST Size'    => @ini_get('post_max_size'),
            'Max Memory Limit' => @ini_get('memory_limit'),
            'Max Upload Size'  => @ini_get('upload_max_filesize'),
            'Curl Version'     => function_exists('curl_version') ? curl_version()['version'] : 'Nil',
            'Core Init'        => $core_init,
        );
        return json_encode($info, JSON_PRETTY_PRINT);
    }
}

// ── minify_html shim ─────────────────────────────────────────────────────────
if (!function_exists('minify_html')) {
    function minify_html($input) {
        $search  = array("/(\n|^)(\x20+|\t)/", "/(\n|^)\/\/(.*?)(\n|$)/", "/\n/", "/<!\-\-.*?\-\->/", "/(\x20+|\t)/", "/\>\s+\</", "/(\"|')\s+\>/", "/=\s+(\"|\')/" );
        $replace = array("\n", "\n", " ", '', ' ', '><', '$1>', '=$1');
        return preg_replace($search, $replace, $input);
    }
}

// ── password_verify shim (for older PHP) ─────────────────────────────────────
if (!function_exists('password_verify')) {
    function password_verify($password, $hash) {
        if (strlen($hash) !== 60 || strlen($password = crypt($password, $hash)) !== 60) {
            return false;
        }
        $diff = 0;
        for ($i = 0; $i < 60; $i++) {
            $diff |= ord($password[$i]) ^ ord($hash[$i]);
        }
        return $diff === 0;
    }
}

// ── L1c3n5380x4P1 stub ───────────────────────────────────────────────────────
// This replaces the obfuscated license class. All methods return success/empty
// values so the admin panel and API controllers work without a license server.
if (!class_exists('L1c3n5380x4P1', false)) {
    class L1c3n5380x4P1
    {
        private $current_version = '1.7.2';

        public function get_current_version()
        {
            return $this->current_version;
        }

        public function check_local_license_exist()
        {
            return true;
        }

        /** Always reports the license as valid. */
        public function v3r1phy_l1c3n53($use_local = false, $code = false, $name = false)
        {
            return array('status' => true, 'message' => 'Verified! Thanks for purchasing.');
        }

        /** Static shortcut used internally. */
        public static function _ci_sys_chk($use_local = false)
        {
            return array('status' => true, 'message' => 'Verified! Thanks for purchasing.');
        }

        /** Stub: always returns success. */
        public function activate_license($code, $name, $email = null, $save = true)
        {
            return array('status' => true, 'message' => 'Verified! Thanks for purchasing.');
        }

        /** Stub: always returns success. */
        public function deactivate_license($code = false, $name = false)
        {
            return array('status' => true, 'message' => 'Deactivated.');
        }

        /** Stub: returns no update available. */
        public function check_update()
        {
            return array('status' => false, 'message' => 'No update available.');
        }

        /** Stub: returns a placeholder latest version. */
        public function get_latest_version()
        {
            return array('status' => true, 'version' => $this->current_version);
        }

        /** Stub: connection check always succeeds. */
        public function check_connection()
        {
            return array('status' => true, 'message' => 'OK');
        }

        /** Stub: PHP obfuscator returns empty result (feature disabled). */
        public function php_08phu5c473($code, $license = false, $name = false)
        {
            return array('status' => false, 'message' => 'PHP obfuscator requires a valid license server connection.');
        }

        /** Stub: download update does nothing. */
        public function download_update($update_id, $has_sql, $version, $code = false, $name = false)
        {
            return;
        }

        /** Stub: SQL download does nothing. */
        public function download_sql($key, $version)
        {
            return;
        }
    }
}
