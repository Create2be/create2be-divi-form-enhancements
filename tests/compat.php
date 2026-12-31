<?php
/**
 * Compatibility tests, run with `wp eval-file tests/compat.php`.
 * Run on a disposable site only: content and settings are created.
 */
defined('ABSPATH') || exit(1);

$failures = 0;
$check = static function ($label, $ok, $detail = null) use (&$failures) {
    echo ($ok ? '  ok     ' : '  FAIL   ') . $label . "\n";
    if (!$ok) {
        $failures++;
        if ($detail !== null) echo '           got: ' . wp_json_encode($detail, JSON_UNESCAPED_UNICODE) . "\n";
    }
};
$guard = static function ($title, callable $test) use ($check) {
    echo "\n$title\n";
    try {
        $test();
    } catch (\Throwable $e) {
        $check('runs without error', false, get_class($e) . ': ' . $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')');
    }
};

echo 'WordPress ' . get_bloginfo('version') . ' · PHP ' . PHP_VERSION . "\n";
require_once ABSPATH . 'wp-admin/includes/plugin.php';
foreach (get_plugins() as $file => $data) {
    if (is_plugin_active($file)) echo "  {$data['Name']} {$data['Version']}\n";
}

$guard('Plugin', static function () use ($check) {
    $check('create2be-divi-form-enhancements is active', is_plugin_active('create2be-divi-form-enhancements/create2be-divi-form-enhancements.php'));
});

$guard('Front-end assets', static function () use ($check) {
    do_action('wp_enqueue_scripts');
    $check('nothing is loaded without Divi', !wp_script_is('c2b-divi-form-enhancements') && !wp_style_is('c2b-divi-form-enhancements'));
    define('ET_BUILDER_VERSION', 'test');
    do_action('wp_enqueue_scripts');
    $check('script loaded with Divi', wp_script_is('c2b-divi-form-enhancements'));
    $check('styles loaded with Divi', wp_style_is('c2b-divi-form-enhancements'));
});

echo $failures ? "\n$failures failure(s).\n" : "\nAll tests passed.\n";
if ($failures) exit(1);
