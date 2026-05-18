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

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

if (!function_exists('crypto_rand_secure')) {
    function crypto_rand_secure($min, $max)
    {
        if ($max <= $min) {
            return $min;
        }

        if (function_exists('random_int')) {
            return random_int($min, $max);
        }

        $range = $max - $min;
        $log = ceil(log($range, 2));
        $bytes = (int) ($log / 8) + 1;
        $bits = (int) $log + 1;
        $filter = (int) (1 << $bits) - 1;
        do {
            if (function_exists('openssl_random_pseudo_bytes')) {
                $buffer = openssl_random_pseudo_bytes($bytes);
            } else {
                $buffer = '';
                for ($i = 0; $i < $bytes; $i++) {
                    $buffer .= chr(mt_rand(0, 255));
                }
            }
            $rnd = hexdec(bin2hex($buffer));
            $rnd = $rnd & $filter;
        } while ($rnd > $range);
        return $min + $rnd;
    }
}

if (!function_exists('gen_token_from_charset')) {
    function gen_token_from_charset($length, $charset)
    {
        $token = '';
        $maxIndex = strlen($charset) - 1;

        if ($maxIndex < 0 || $length <= 0) {
            return $token;
        }

        for ($i = 0; $i < $length; $i++) {
            $token .= $charset[crypto_rand_secure(0, $maxIndex)];
        }

        return $token;
    }
}

if (!function_exists('gen_token')) {
    function gen_token($length, $alphabets = false)
    {
        if ($alphabets) {
            $codeAlphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        } else {
            $codeAlphabet = "0123456789";
        }
        return gen_token_from_charset((int) $length, $codeAlphabet);
    }
}

if (!function_exists('gen_code')) {
    function gen_code($format)
    {
        $format = trim((string) $format);
        if ($format === '') {
            $format = '{[Y]}{[Y]}{[Y]}{[Y]}-{[X]}{[X]}{[X]}{[X]}-{[Z]}{[Z]}{[Z]}{[Z]}';
        }

        $times = substr_count($format, "{[X]}");
        for ($i = 0; $i < $times; $i++) {
            $format = str_replace_first("{[X]}", gen_token(1), $format);
        }
        $times = substr_count($format, "{[Y]}");
        for ($i = 0; $i < $times; $i++) {
            $format = str_replace_first("{[Y]}", gen_token(1, true), $format);
        }
        $times = substr_count($format, "{[Z]}");
        for ($i = 0; $i < $times; $i++) {
            $format = str_replace_first("{[Z]}", gen_token_from_charset(1, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), $format);
        }
        return strtoupper($format);
    }
}


