<?php
// Isolated transport regression test; not a substitute for WordPress integration.
define('ABSPATH', __DIR__);
function plugin_dir_path($path) { return dirname($path) . '/'; }
function add_action(...$args) {}
class WP_Error {
    public $code;
    public function __construct($code, $message = '', $data = []) { $this->code = $code; }
}
function is_wp_error($value) { return $value instanceof WP_Error; }
function get_option($key, $default = '') { return $GLOBALS['options'][$key] ?? $default; }
function wp_parse_url($url, $component) { return parse_url($url, $component); }
function wp_http_validate_url($url) { return parse_url($url, PHP_URL_HOST) === 'crm.example.org' ? $url : false; }
function wp_json_encode($value) { return json_encode($value); }
function wp_safe_remote_post($url, $args) {
    $GLOBALS['requests'][] = [$url, $args];
    return $GLOBALS['response'];
}
function wp_remote_retrieve_response_code($response) { return $response['status']; }
function get_userdata($id) { return false; }
function wc_get_order($id) { return false; }
require __DIR__ . '/../index.php';
function check($value, $message) {
    if (!$value) { fwrite(STDERR, "FAIL: $message\n"); exit(1); }
}
$options = []; $requests = [];
$payload = ['email' => 'test@example.org'];
check(perfex_sync_send_to_api($payload)->code === 'perfex_sync_configuration', 'missing configuration');
$options = ['perfex_api_url' => 'http://crm.example.org', 'perfex_api_key' => 'test-key'];
check(is_wp_error(perfex_sync_send_to_api($payload)), 'HTTP endpoint rejected');
$options['perfex_api_url'] = 'https://127.0.0.1';
check(is_wp_error(perfex_sync_send_to_api($payload)), 'unsafe endpoint rejected');
check(count($requests) === 0, 'no request for invalid configuration');
$options['perfex_api_url'] = 'https://crm.example.org/api';
$options['perfex_api_key'] = 'your-api-key';
check(is_wp_error(perfex_sync_send_to_api($payload)), 'placeholder key rejected');
$options['perfex_api_key'] = 'test-key';
foreach ([200, 201, 204, 299] as $status) {
    $response = ['status' => $status];
    check(perfex_sync_send_to_api($payload) === true, "accepted $status");
}
foreach ([301, 400, 401, 429, 500] as $status) {
    $response = ['status' => $status];
    check(perfex_sync_send_to_api($payload)->code === 'perfex_sync_http', "rejected $status");
}
$response = new WP_Error('timeout');
check(perfex_sync_send_to_api($payload)->code === 'perfex_sync_network', 'network failure');
foreach ($requests as [$url, $args]) {
    check($args['redirection'] === 0 && $args['timeout'] === 8, 'bounded non-redirecting transport');
    check($args['headers']['Authorization'] === 'Bearer test-key', 'auth header');
    check(json_decode($args['body'], true) === $payload, 'JSON payload');
}
$before = count($requests);
perfex_sync_user_register(1); perfex_sync_order_created(1);
check(count($requests) === $before, 'missing user/order handled safely');
echo "Transport regression checks passed.\n";
