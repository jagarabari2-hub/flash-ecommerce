<?php
declare(strict_types=1);

/**
 * Database layer. Every query goes through prepared statements, so user input
 * is never concatenated into SQL.
 */

function db(): mysqli
{
    static $conn = null;
    if ($conn instanceof mysqli) {
        return $conn;
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $conn->set_charset('utf8mb4');
    } catch (mysqli_sql_exception $e) {
        error_log('DB connection failed: ' . $e->getMessage());
        http_response_code(500);
        exit('The store is temporarily unavailable. Please try again later.');
    }
    return $conn;
}

/** Run a prepared statement and return it. $types uses mysqli codes: s, i, d. */
function db_run(string $sql, string $types = '', array $params = []): mysqli_stmt
{
    $stmt = db()->prepare($sql);
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt;
}

/** All rows as associative arrays. */
function db_all(string $sql, string $types = '', array $params = []): array
{
    $stmt = db_run($sql, $types, $params);
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}

/** First row or null. */
function db_row(string $sql, string $types = '', array $params = []): ?array
{
    $rows = db_all($sql, $types, $params);
    return $rows[0] ?? null;
}

/** First column of first row, or null. */
function db_value(string $sql, string $types = '', array $params = [])
{
    $row = db_row($sql, $types, $params);
    return $row ? reset($row) : null;
}

/** Run INSERT/UPDATE/DELETE. Returns affected rows. */
function db_exec(string $sql, string $types = '', array $params = []): int
{
    $stmt = db_run($sql, $types, $params);
    $n = $stmt->affected_rows;
    $stmt->close();
    return $n;
}
