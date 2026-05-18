<?php
defined('BASEPATH') or exit('No direct script access allowed');

// ── Helper: routes that skip all checks ─────────────────────────────────────
function _lb_route_is_excluded($controller) {
    static $excluded = array('api_external', 'api_internal', 'cron');
    return in_array($controller, $excluded, true);
}

// ── License redirect removed — always "validated" ───────────────────────────
function _lb_should_redirect_to_verify($CI) {
    return false; // Never redirect; license is always valid.
}

// ── SSL redirect (kept functional) ──────────────────────────────────────────
function _lb_force_ssl_redirect($CI) {
    if (!$CI->config->config['force_ssl']) {
        return;
    }
    if (_lb_route_is_excluded($CI->router->fetch_class())) {
        return;
    }
    $CI->config->config['base_url'] = str_replace('http://', 'https://', $CI->config->config['base_url']);
    if (!is_https()) {
        redirect('https://' . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI']);
        exit;
    }
}

// ── Timezone helper ──────────────────────────────────────────────────────────
function _lb_apply_runtime_timezone($CI) {
    if (!defined('LICENSEBOX_THEME')) {
        define('LICENSEBOX_THEME', 'material');
    }
    $tz = $CI->user_model->get_config_from_db('server_timezone');
    if (empty($tz)) {
        return;
    }
    date_default_timezone_set(trim(strip_tags($tz)));
    $now    = new DateTime();
    $offset = $now->getOffset() / 60;
    $sign   = $offset < 0 ? -1 : 1;
    $offset = abs($offset);
    $hours  = floor($offset / 60);
    $offset -= $hours * 60;
    $tzStr  = sprintf('%+d:%02d', $hours * $sign, $offset);
    $CI->db->simple_query("SET time_zone='{$tzStr}';");
}

// ── Hook functions ───────────────────────────────────────────────────────────
function load_init_configs($a = false, $b = false, $c = false) {
    $CI =& get_instance();
    // No license gate — proceed directly.
    _lb_apply_runtime_timezone($CI);
}

function force_ssl() {
    $CI =& get_instance();
    _lb_force_ssl_redirect($CI);
}
