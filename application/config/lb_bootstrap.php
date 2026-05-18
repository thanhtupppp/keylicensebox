<?php
if (count(get_included_files()) == 1) {
    exit('No direct script access allowed');
}

// All runtime binding checks are bypassed.
// The nonce and bindings JSON are kept for compatibility but not verified.
defined('LB_BOOTSTRAP_BINDINGS_ACTIVE') or define('LB_BOOTSTRAP_BINDINGS_ACTIVE', true);
defined('LB_BOOTSTRAP_NONCE')           or define('LB_BOOTSTRAP_NONCE', 'nulled_nonce_free');
defined('LB_BOOTSTRAP_BINDINGS_JSON')   or define('LB_BOOTSTRAP_BINDINGS_JSON', '{}');
