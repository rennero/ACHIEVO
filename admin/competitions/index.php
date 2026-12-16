<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

admin_require_auth();

$query = $_SERVER['QUERY_STRING'] ?? '';
admin_redirect('dashboard.php' . ($query !== '' ? '?' . $query : ''));
