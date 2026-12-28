<?php
declare(strict_types=1);

const MIN_PASSWORD_LENGTH = 8;
const LOGIN_MAX_FAILURES = 5;     // per email or per IP ...
const LOGIN_WINDOW_MINUTES = 15;  // ... within this window

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function current_user(): ?array
{
    static $user = false;
    if (!is_logged_in()) {
        return null;
    }
    if ($user === false) {
        $user = db_row('SELECT id, email, created_at FROM users WHERE id = ?', 'i', [(int) $_SESSION['user_id']]);
        if (!$user) {               // account deleted while logged in
            logout_user();
            $user = null;
        }
    }
    return $user;
}

/** Send guests to the login page and come back afterwards. */
function require_login(): void
{
    if (!is_logged_in()) {
        flash('Please log in to continue.', 'warning');
        redirect('login.php?next=' . rawurlencode(current_local_url()));
    }
}

function normalize_email(string $email): string
{
    return mb_strtolower(trim($email));
}

function validate_password(string $password): ?string
{
    if (strlen($password) < MIN_PASSWORD_LENGTH) {
        return 'Password must be at least ' . MIN_PASSWORD_LENGTH . ' characters.';
    }
    if (strlen($password) > 72) {   // bcrypt ignores everything past 72 bytes
        return 'Password must be 72 characters or fewer.';
    }
    if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
        return 'Password must contain at least one letter and one number.';
    }
    return null;
}

/** @return array{ok:bool,message:string} */
function register_user(string $email, string $password, string $confirm): array
{
    $email = normalize_email($email);

    if ($email === '' || strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'message' => 'Please enter a valid email address.'];
    }
    if ($password !== $confirm) {
        return ['ok' => false, 'message' => 'Passwords do not match.'];
    }
    if ($error = validate_password($password)) {
        return ['ok' => false, 'message' => $error];
    }

    try {
        db_exec(
            'INSERT INTO users (email, password_hash) VALUES (?, ?)',
            'ss',
            [$email, password_hash($password, PASSWORD_DEFAULT)]
        );
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() === 1062) {   // duplicate key on the unique email index
            return ['ok' => false, 'message' => 'That email is already registered. Try logging in.'];
        }
        error_log('Registration failed: ' . $e->getMessage());
        return ['ok' => false, 'message' => 'Could not create your account. Please try again.'];
    }
    return ['ok' => true, 'message' => 'Account created. Please log in.'];
}

function login_throttled(string $email): bool
{
    $failures = (int) db_value(
        'SELECT COUNT(*) FROM login_attempts
          WHERE (email = ? OR ip = ?) AND attempted_at > (NOW() - INTERVAL ' . LOGIN_WINDOW_MINUTES . ' MINUTE)',
        'ss',
        [$email, client_ip()]
    );
    return $failures >= LOGIN_MAX_FAILURES;
}

/** @return array{ok:bool,message:string} */
function login_user(string $email, string $password): array
{
    $email = normalize_email($email);
    $generic = ['ok' => false, 'message' => 'Incorrect email or password.'];

    if ($email === '' || $password === '' || strlen($email) > 190 || strlen($password) > 1000) {
        return $generic;
    }
    if (login_throttled($email)) {
        return ['ok' => false, 'message' => 'Too many failed attempts. Please wait ' . LOGIN_WINDOW_MINUTES . ' minutes and try again.'];
    }

    $user = db_row('SELECT id, email, password_hash FROM users WHERE email = ?', 's', [$email]);

    // Always run one hash check so response time doesn't reveal whether the email exists.
    $hash = $user['password_hash'] ?? password_hash('timing-equaliser', PASSWORD_DEFAULT);
    $valid = password_verify($password, $hash) && $user !== null;

    if (!$valid) {
        db_exec('INSERT INTO login_attempts (email, ip) VALUES (?, ?)', 'ss', [$email, client_ip()]);
        return $generic;
    }

    // Upgrade the hash silently if PHP's default algorithm/cost has improved.
    if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
        db_exec('UPDATE users SET password_hash = ? WHERE id = ?', 'si',
            [password_hash($password, PASSWORD_DEFAULT), $user['id']]);
    }

    db_exec('DELETE FROM login_attempts WHERE email = ?', 's', [$email]);
    db_exec('DELETE FROM login_attempts WHERE attempted_at < (NOW() - INTERVAL 1 DAY)');

    session_regenerate_id(true);    // prevents session fixation
    $_SESSION['user_id'] = (int) $user['id'];
    return ['ok' => true, 'message' => 'Welcome back!'];
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600, 'path' => $p['path'], 'domain' => $p['domain'],
            'secure' => $p['secure'], 'httponly' => $p['httponly'], 'samesite' => $p['samesite'] ?: 'Lax',
        ]);
    }
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

/** @return array{ok:bool,message:string} */
function change_password(int $userId, string $current, string $new, string $confirm): array
{
    $hash = (string) db_value('SELECT password_hash FROM users WHERE id = ?', 'i', [$userId]);
    if (!password_verify($current, $hash)) {
        return ['ok' => false, 'message' => 'Your current password is incorrect.'];
    }
    if ($new !== $confirm) {
        return ['ok' => false, 'message' => 'New passwords do not match.'];
    }
    if ($error = validate_password($new)) {
        return ['ok' => false, 'message' => $error];
    }
    db_exec('UPDATE users SET password_hash = ? WHERE id = ?', 'si', [password_hash($new, PASSWORD_DEFAULT), $userId]);
    session_regenerate_id(true);
    return ['ok' => true, 'message' => 'Password updated.'];
}
