<?php
require_once 'auth.php';

send_no_cache_headers();

clear_login_session();

// Redirect to login
header("Location: login.php");
exit();
?>
