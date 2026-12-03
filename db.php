<?php
declare(strict_types=1);

/**
 * Open a UTF-8 MySQLi connection to the job-finder database.
 *
 * @throws mysqli_sql_exception When the connection or charset setup fails.
 */
function getDbConnection(): mysqli
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $conn = mysqli_connect('localhost', 'root', '', 'job-finder');
    mysqli_set_charset($conn, 'utf8mb4');

    return $conn;
}

/**
 * Escape a value for safe HTML output.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
