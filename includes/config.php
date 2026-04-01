<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$db = "flat_booking";

// Note: Ensure the database exists. Create it using the database.sql if you haven't!
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Global Site Settings
$settings = [];
$settings_query = "SELECT setting_key, setting_value FROM site_settings";
$settings_result = $conn->query($settings_query);
if ($settings_result) {
    while ($row = $settings_result->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}

function get_setting($key, $default = '') {
    global $settings;
    return $settings[$key] ?? $default;
}

function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(strip_tags(trim($data))));
}
?>
