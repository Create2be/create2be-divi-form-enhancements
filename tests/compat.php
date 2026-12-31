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

$guard('Updates', static function () use ($check) {
    $file = 'create2be-divi-form-enhancements/create2be-divi-form-enhancements.php';
    $installed = get_plugin_data(WP_PLUGIN_DIR . "/$file", false, false);
    $check('Update URI header matches the repository', $installed['UpdateURI'] === Create2be\FormEnhancements\Updates\REPOSITORY, $installed['UpdateURI']);

    // WordPress.org and GitHub are simulated.
    $reply = null;
    $asked = [];
    $mock = static function ($value, $request, $url) use (&$reply, &$asked) {
        $answer = static fn($code, $body) => ['headers' => [], 'body' => $body, 'response' => ['code' => $code, 'message' => ''], 'cookies' => [], 'filename' => null];
        if (str_contains($url, 'api.wordpress.org')) return $answer(200, '{"plugins":[],"translations":[],"no_update":[]}');
        if (strpos($url, Create2be\FormEnhancements\Updates\REPOSITORY . '/') !== 0) return $answer(404, ''); // Other plugins.
        $asked[] = [$url, $request['user-agent']];
        return is_array($reply) ? $answer(200, wp_json_encode($reply)) : $answer(404, 'Not Found');
    };
    add_filter('pre_http_request', $mock, 10, 3);
    $updates = static function ($release) use (&$reply, $file) {
        $reply = $release;
        delete_site_transient('update_plugins');
        wp_update_plugins();
        $found = get_site_transient('update_plugins');
        return [$found->response[$file] ?? null, $found->no_update[$file] ?? null];
    };
    $release = ['version' => '99.1.0', 'requires' => '6.7', 'requires_php' => '8.2', 'tested' => '7.2'];

    [$new] = $updates($release);
    $check('new version offered', ($new->new_version ?? '') === '99.1.0', $new);
    $check('package taken from the repository', ($new->package ?? '') === Create2be\FormEnhancements\Updates\REPOSITORY . '/releases/download/99.1.0/create2be-divi-form-enhancements.zip', $new);
    $check('site address not disclosed', $asked === [[Create2be\FormEnhancements\Updates\REPOSITORY . '/releases/latest/download/update.json', 'WordPress']], $asked);
    [$new, $same] = $updates(['version' => $installed['Version']] + $release);
    $check('current version: nothing offered', $new === null && $same !== null, [$new, $same]);
    $check('release not found: nothing offered', $updates(null)[0] === null);
    $check('invalid release file: nothing offered', $updates(['version' => '99/../x'] + $release)[0] === null && $updates(['version' => '99.1.0'])[0] === null);
    $check('other GitHub plugins unaffected', apply_filters('update_plugins_github.com', false, ['UpdateURI' => 'https://github.com/other/plugin'], 'other/other.php', []) === false);

    require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
    $reply = $release;
    $details = plugins_api('plugin_information', ['slug' => 'create2be-divi-form-enhancements']);
    $check('details window', !is_wp_error($details) && $details->version === '99.1.0', $details);
    remove_filter('pre_http_request', $mock);
    delete_site_transient('update_plugins');
});

echo $failures ? "\n$failures failure(s).\n" : "\nAll tests passed.\n";
if ($failures) exit(1);
