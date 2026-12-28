<?php
declare(strict_types=1);

/* ---------------------------------------------------------------- output */

/** Escape for HTML output. Use on EVERY dynamic value printed into a page. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function money($amount): string
{
    return STORE_CURRENCY . number_format((float) $amount, 2);
}

/* -------------------------------------------------------------- requests */

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

function wants_json(): bool
{
    return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
}

function client_ip(): string
{
    return substr((string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}

/** Read a trimmed string from POST/GET with a hard length cap. */
function input(string $key, string $source = 'POST', int $max = 255): string
{
    $bag = $source === 'GET' ? $_GET : $_POST;
    $value = $bag[$key] ?? '';
    return is_string($value) ? mb_substr(trim($value), 0, $max) : '';
}

function input_int(string $key, string $source = 'GET', int $default = 0): int
{
    $bag = $source === 'GET' ? $_GET : $_POST;
    $value = $bag[$key] ?? null;
    return (is_string($value) || is_int($value)) && preg_match('/^\d{1,9}$/', (string) $value)
        ? (int) $value
        : $default;
}

/* ------------------------------------------------------------- redirects */

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/**
 * Only allow redirects to a local page like "cart.php" or "products.php?page=2".
 * Blocks open redirects such as "//evil.com" or "https://evil.com".
 */
function safe_local_url(?string $url, string $fallback = 'index.php'): string
{
    $url = (string) $url;
    if ($url !== '' && preg_match('#^[a-z0-9_\-]+\.php(\?[A-Za-z0-9_=&%.\-+]*)?$#i', $url)) {
        return $url;
    }
    return $fallback;
}

/** Current page as a safe local URL (used for "return to this page" fields). */
function current_local_url(): string
{
    $path = basename(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: 'index.php');
    $query = $_SERVER['QUERY_STRING'] ?? '';
    return safe_local_url($path . ($query !== '' ? '?' . $query : ''));
}

/* ----------------------------------------------------------------- flash */

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'][] = ['message' => $message, 'type' => $type];
}

function flash_pull(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

/* ------------------------------------------------------------------ CSRF */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    $sent = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($sent) && $sent !== '' && hash_equals(csrf_token(), $sent);
}

/** Call at the top of every POST handler. */
function csrf_require(): void
{
    if (csrf_valid()) {
        return;
    }
    if (wants_json()) {
        json_response(['ok' => false, 'message' => 'Session expired. Please reload the page.'], 419);
    }
    flash('Your session expired. Please try again.', 'danger');
    redirect(safe_local_url($_POST['return_to'] ?? '', 'index.php'));
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/* ---------------------------------------------------------------- images */

/** Resolve a product image: remote https URL, local upload, or generated placeholder. */
function product_image(?string $image, string $name): string
{
    $image = (string) $image;
    if (preg_match('#^https://[^\s"\'<>]+$#i', $image)) {
        return $image;
    }
    if (preg_match('/^[A-Za-z0-9._-]+$/', $image) && is_file(BASE_PATH . '/assets/img/products/' . $image)) {
        return 'assets/img/products/' . $image;
    }
    return 'placeholder.php?text=' . rawurlencode($name);
}

function category_image(?string $image, string $name): string
{
    $image = (string) $image;
    if (preg_match('#^https://[^\s"\'<>]+$#i', $image)) {
        return $image;
    }
    if (preg_match('/^[A-Za-z0-9._-]+$/', $image) && is_file(BASE_PATH . '/assets/img/categories/' . $image)) {
        return 'assets/img/categories/' . $image;
    }
    return 'placeholder.php?text=' . rawurlencode($name);
}

/* ------------------------------------------------------------ pagination */

function paginate(int $total, int $page, int $perPage): array
{
    $pages = max(1, (int) ceil($total / $perPage));
    $page = min(max(1, $page), $pages);
    return ['page' => $page, 'pages' => $pages, 'offset' => ($page - 1) * $perPage, 'per_page' => $perPage];
}
