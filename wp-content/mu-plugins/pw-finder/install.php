<?php
defined('WP_CLI') && WP_CLI || exit;
$result=pwf_install_pages();
if (is_wp_error($result)) WP_CLI::error($result->get_error_message());
print_r($result);
