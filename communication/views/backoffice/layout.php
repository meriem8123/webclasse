<?php
// Simple backoffice layout wrapper that re-uses the header/footer includes.
// It expects the view to set `$page_body` (HTML string) before requiring this file.
$page_body = $page_body ?? '';
// Provide a fallback APP_BASE if not set by the router/views.
$APP_BASE = $APP_BASE ?? (defined('BASE_URL') ? BASE_URL : '');
require __DIR__ . '/../layouts/backoffice_header.php';
echo $page_body;
require __DIR__ . '/../layouts/backoffice_footer.php';

?>
