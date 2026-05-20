<?php

// =====================================================
// LOAD SESSION CONFIG
// =====================================================

include_once __DIR__ . '/../config/session.php';

// =====================================================
// CLEAR SESSION DATA
// =====================================================

$_SESSION = [];

// =====================================================
// DESTROY SESSION COOKIE (SECURE LOGOUT)
// =====================================================

if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// =====================================================
// DESTROY SESSION
// =====================================================

session_destroy();

// =====================================================
// REDIRECT TO LOGIN PAGE
// =====================================================

header("Location: ../index.php");
exit();
