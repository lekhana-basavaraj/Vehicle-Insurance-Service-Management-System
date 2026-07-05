<?php
include 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $password === '') {
        echo "<script>alert('Enter both name and password'); window.location.href='login.html';</script>";
        exit;
    }

    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE name = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            // Successful login: set session and redirect
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            echo "<script>window.location.href='index.html';</script>";
            exit;
        } else {
            echo "<script>alert('Incorrect password'); window.location.href='login.html';</script>";
            exit;
        }
    } else {
        echo "<script>alert('User not found'); window.location.href='login.html';</script>";
        exit;
    }

    $stmt->close();
    $conn->close();
}
?>
