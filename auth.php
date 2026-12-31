<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SESSION_TIMEOUT_SECONDS', 1800);

function send_no_cache_headers()
{
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');

}

function redirect_to_login()
{
    header('Location: login.php');
    exit();
}

function clear_login_session()
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

function session_is_expired()
{
    return isset($_SESSION['last_activity']) &&
        (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT_SECONDS;
}

function user_is_logged_in()
{
    return !empty($_SESSION['user']) && !session_is_expired();
}

function require_login()
{
    send_no_cache_headers();

    if (empty($_SESSION['user'])) {
        redirect_to_login();
    }

    if (session_is_expired()) {
        clear_login_session();
        redirect_to_login();
    }

    $_SESSION['last_activity'] = time();
}

// function protected_page_history_script()
// {
//     return '<script>
// window.addEventListener("pageshow", function () {
//     fetch("auth_status.php", { cache: "no-store", credentials: "same-origin" })
//         .then(function (response) { return response.json(); })
//         .then(function (data) {
//             if (!data.loggedIn) {
//                 window.location.replace("login.php");
//             }
//         })
//         .catch(function () {
//             window.location.replace("login.php");
//         });
// });
// </script>';
// }

function home_page()
{
    return ($_SESSION['role'] ?? '') === 'admin' ? 'dashboard.php' : 'user_dashboard.php';
}

function require_role($role)
{
    require_login();
    if (($_SESSION['role'] ?? 'user') !== $role) {
        header('Location: ' . home_page());
        exit();
    }
    // Every form post must carry the session token
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals(csrf_token(), $_POST['token'] ?? '')) {
        die('Invalid request. Go back and reload the page.');
    }
}

function csrf_token()
{
    return $_SESSION['token'] ??= bin2hex(random_bytes(16));
}

function token_field()
{
    return '<input type="hidden" name="token" value="' . csrf_token() . '">';
}
