<?php
session_start();

const DEFAULT_USER = 'hamza';
const DEFAULT_PASS = '123321';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username === DEFAULT_USER && $password === DEFAULT_PASS) {
    $_SESSION['user'] = $username;
    header('Location: welcome.php');
    exit;
}

$_SESSION['error'] = 'Login failed';
header('Location: login.php');
exit;
