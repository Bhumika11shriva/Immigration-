<?php

include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php#contact");
    exit;
}

$name    = trim($_POST["name"] ?? "");
$phone   = trim($_POST["phone"] ?? "");
$email   = trim($_POST["email"] ?? "");
$service = trim($_POST["service"] ?? "");
$message = trim($_POST["message"] ?? "");


/* Validation */

if (
    $name === "" ||
    $phone === "" ||
    $email === "" ||
    $service === "" ||
    $message === ""
) {
    header("Location: ../index.php?status=empty#contact");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../index.php?status=email#contact");
    exit;
}


/* Database Insert */

$sql = "INSERT INTO contact_messages
        (name, phone, email, service, message)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    header("Location: ../index.php?status=error#contact");
    exit;
}

$stmt->bind_param(
    "sssss",
    $name,
    $phone,
    $email,
    $service,
    $message
);

if ($stmt->execute()) {

    $stmt->close();
    $conn->close();

    header("Location: ../index.php?contact=success#contact");
    exit;

} else {

    $stmt->close();
    $conn->close();

    header("Location: ../index.php?status=error#contact");
    exit;

}

?>
