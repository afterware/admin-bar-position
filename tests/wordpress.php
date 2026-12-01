<?php
// Require after wp-load.php with the plugin active; uses an existing administrator.
$admins = get_users(['role' => 'administrator', 'number' => 1, 'fields' => 'ID']);
if (!$admins) throw new Exception('fixture requires an existing administrator');
wp_set_current_user(0);
ob_start(); do_action('wp_head'); $anonymous = ob_get_clean();
if (strpos($anonymous, 'bottom: 0;') !== false && strpos($anonymous, '#wpadminbar') !== false) throw new Exception('anonymous admin bar CSS found');
wp_set_current_user($admins[0]);
ob_start(); do_action('wp_head'); $logged = ob_get_clean();
if (strpos($logged, '#wpadminbar') === false || strpos($logged, 'bottom: 0;') === false) throw new Exception('logged in admin bar CSS missing');
do_action('wp_enqueue_scripts');
if (!wp_script_is('adminbar-position.js', 'enqueued')) throw new Exception('position script not enqueued');
echo "admin-bar-position WP hooks OK\n";
