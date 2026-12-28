<?php
require __DIR__ . '/includes/bootstrap.php';

// Logging out changes state, so it only works via POST with a valid CSRF token.
if (!is_post()) {
    redirect('index.php');
}
csrf_require();
logout_user();

// The old session is gone, so start a fresh one just to carry the goodbye message.
session_start();
flash('You have been logged out.');
redirect('index.php');
