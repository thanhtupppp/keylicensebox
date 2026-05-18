<?php
declare(strict_types = 1);

/**
 * Minimal PSR-4 autoloader for the bundled Gettext classes.
 */
spl_autoload_register(function ($class) {
    $prefix = 'Gettext\\';
    $base_dir = __DIR__ . DIRECTORY_SEPARATOR;

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    $relative_class = substr($class, strlen($prefix));
    $file = $base_dir . str_replace('\\', DIRECTORY_SEPARATOR, $relative_class) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

if (!function_exists('__')) {
    function __($message)
    {
        return \Gettext\Translator::translate((string) $message);
    }
}
