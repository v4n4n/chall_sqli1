<?php
session_start();
include("header.php");
$database = make_connection("advanced_db");

if (!isset($_SESSION['username']))
    die(header("Location: level7.php"));

$username = $_SESSION['username'];
if (isset($_POST['button'])) {
    try {
        $sql = "SELECT email FROM users WHERE username='$username'";
        $db_result = $database->query($sql);
        $row = $db_result->fetch_assoc();
// array // Get the first row
//a' UNION SELECT password FROM users WHERE username='FLAG'#
        if (isset($row)) 
            $message = $row['email'];
            
    } catch (mysqli_sql_exception $e) {
        $message = $e->getMessage();
    }
}

include("../static/html/profile.html");
