<?php
/**
 * LicenseBox
 *
 * LicenseBox is a full-fledged licenser and updates manager.
 *
 * @package LicenseBox
 * @author CodeMonks
 * @see https://licensebox.app
 * @link https://codecanyon.net/item/licensebox-php-license-and-updates-manager/22351237
 * @license https://codecanyon.net/licenses/standard (Regular or Extended License)
 * @copyright Copyright (c) 2026, CodeMonks. (https://www.licensebox.app)
 * @version 1.7.2
 */

defined('BASEPATH') or exit('No direct script access allowed');

/* External-API license activation extra response field value.
 * Usage:
 *  {[license_type]} for returning the license type
 *  {[client_email]} for returning client's email address
 *  {[license_expiry]} for returning license expiry date
 *  {[support_expiry]} for returning support expiry date
 *  {[updates_expiry]} for returning updates expiry date
 */
$config['extra_field_response'] = null;

/* Force HTTPS Connection
 * Usage:
 *  TRUE to force HTTPS connection
 *  FALSE to use (default) connection
 */
$config['force_ssl'] = false;

/* Demo Mode
 * Usage:
 *  TRUE to enable demo restrictions for selected write actions
 *  FALSE to disable demo restrictions
 * This can be overridden via environment variable DEMO_MODE.
 */
$config['demo_mode'] = false;


