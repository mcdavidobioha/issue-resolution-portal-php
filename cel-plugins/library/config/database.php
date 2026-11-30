<?php
mysqli_report(MYSQLI_REPORT_OFF);
$link = mysqli_connect(
    getenv('PORTAL_DB_HOST') ?: '127.0.0.1',
    getenv('PORTAL_DB_USER') ?: '',
    getenv('PORTAL_DB_PASSWORD') ?: '',
    getenv('PORTAL_DB_NAME') ?: ''
);

if (!$link) {
    http_response_code(503);
    exit('The ticket database is unavailable. Check the portal configuration.');
}
mysqli_set_charset($link, 'utf8mb4');
