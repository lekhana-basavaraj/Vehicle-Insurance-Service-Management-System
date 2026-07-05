<?php
include 'db_connect.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}
// then fetch messages and show table...
