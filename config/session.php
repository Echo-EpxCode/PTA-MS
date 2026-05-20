<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =====================================================
// FLASH MESSAGE HELPERS (SAFE REDECLARATION GUARD)
// =====================================================

if (!function_exists('set_flash')) {

    function set_flash($type, $message)
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }
}

if (!function_exists('display_flash')) {

    function display_flash()
    {
        if (!isset($_SESSION['flash']))
            return;

        $type = $_SESSION['flash']['type'];
        $message = $_SESSION['flash']['message'];

        unset($_SESSION['flash']);

        echo "
        <div id='flashMessage' class='alert alert-$type shadow-sm'>
            $message
        </div>

        <script>
            setTimeout(() => {
                const el = document.getElementById('flashMessage');
                if (el) {
                    el.style.transition = '0.5s ease';
                    el.style.opacity = '0';
                    setTimeout(() => el.remove(), 500);
                }
            }, 5000);
        </script>
        ";
    }
}
