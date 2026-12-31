<?php
mysqli_report(MYSQLI_REPORT_OFF);
// Tries your password first, then the XAMPP default (empty)
$conn = @mysqli_connect("localhost", "root", "jay@1580") ?: @mysqli_connect("localhost", "root", "");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
if (!mysqli_select_db($conn, "user_db") && !defined('SETUP')) {
    die('Database not found. <a href="setup.php">Run setup first</a>.');
}
