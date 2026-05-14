<?php
include 'config.php';
session_start(); // start session for flash message
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['id']) && isset($_GET['type'])) {
    $id = intval($_GET['id']);
    $type = $_GET['type'];

    if ($type === 'alumni') {
        $table = 'alumni';
        $redirect = 'view_alumni.php';
    } elseif ($type === 'event') {
        $table = 'events';
        $redirect = 'view_events.php';
    } else {
        die("Invalid type specified.");
    }

    $delete = mysqli_query($conn, "DELETE FROM $table WHERE id = $id");

    if ($delete) {
        // Set flash message
        $_SESSION['success_msg'] = ucfirst($type) . " deleted successfully";
        header("Location: $redirect");
        exit();
    } else {
        die("Error deleting record: " . mysqli_error($conn));
    }
} else {
    die("Invalid request.");
}