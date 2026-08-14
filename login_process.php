<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$email    = trim($_POST["email"] ?? "");
$password = trim($_POST["password"] ?? "");

if ($email === "" || $password === "") {
    header("Location: login.php?status=empty");
    exit;
}

$sql = "SELECT id, full_name, email, password FROM users WHERE email = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    header("Location: login.php?status=empty");
    exit;
}

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user["password"])) {

        $stmt->close();
        $conn->close();

        session_regenerate_id(true);

        $_SESSION["user_id"]    = $user["id"];
        $_SESSION["user_name"]  = $user["full_name"];
        $_SESSION["user_email"] = $user["email"];

        header("Location: index.php");
        exit;
    }
}

$stmt->close();
$conn->close();

header("Location: login.php?status=invalid");
exit;

?>
