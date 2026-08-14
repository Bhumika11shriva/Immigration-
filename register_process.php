<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.php");
    exit;
}

$full_name        = trim($_POST["full_name"] ?? "");
$email             = trim($_POST["email"] ?? "");
$phone             = trim($_POST["phone"] ?? "");
$password          = trim($_POST["password"] ?? "");
$confirm_password  = trim($_POST["confirm_password"] ?? "");

$redirect_back = "register.php?name=" . urlencode($full_name)
    . "&email=" . urlencode($email)
    . "&phone=" . urlencode($phone);


/* Validation */

if (
    $full_name === "" ||
    $email === "" ||
    $phone === "" ||
    $password === "" ||
    $confirm_password === ""
) {
    header("Location: " . $redirect_back . "&status=empty");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: " . $redirect_back . "&status=email");
    exit;
}

if (strlen($password) < 6) {
    header("Location: " . $redirect_back . "&status=short");
    exit;
}

if ($password !== $confirm_password) {
    header("Location: " . $redirect_back . "&status=mismatch");
    exit;
}


/* Check if email already exists */

$check_sql = "SELECT id FROM users WHERE email = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("s", $email);
$check_stmt->execute();
$check_stmt->store_result();

if ($check_stmt->num_rows > 0) {
    $check_stmt->close();
    $conn->close();
    header("Location: " . $redirect_back . "&status=exists");
    exit;
}

$check_stmt->close();


/* Insert new user */

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    header("Location: " . $redirect_back . "&status=error");
    exit;
}

$stmt->bind_param("ssss", $full_name, $email, $phone, $hashed_password);

if ($stmt->execute()) {

    $stmt->close();
    $conn->close();

    header("Location: login.php?status=registered");
    exit;

} else {

    $stmt->close();
    $conn->close();

    header("Location: " . $redirect_back . "&status=error");
    exit;

}

?>
