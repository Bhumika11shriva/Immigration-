<?php

include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$country = trim($_POST["country"] ?? "");
$visa_type = trim($_POST["visa_type"] ?? "");
$remarks = trim($_POST["remarks"] ?? "");


/* Validation */

if (
    $name === "" ||
    $email === "" ||
    $phone === "" ||
    $country === "" ||
    $visa_type === ""
) {
    header("Location: ../index.php?application=empty#contact");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../index.php?application=email#contact");
    exit;
}


/* Generate Application Number */

$year = date("Y");

$result = $conn->query(
    "SELECT id FROM applications ORDER BY id DESC LIMIT 1"
);

if ($result && $result->num_rows > 0) {

    $last = $result->fetch_assoc();

    $next_id = $last["id"] + 1;

} else {

    $next_id = 1;
}

$application_no =
    "GV" . $year . str_pad($next_id, 4, "0", STR_PAD_LEFT);


/* Insert Application */

$sql = "INSERT INTO applications
        (application_no, name, email, phone, country, visa_type, remarks)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database Error: " . $conn->error);
}

$stmt->bind_param(
    "sssssss",
    $application_no,
    $name,
    $email,
    $phone,
    $country,
    $visa_type,
    $remarks
);


if ($stmt->execute()) {

    header(
        "Location: ../index.php?application=success&number="
        . urlencode($application_no)
        . "#contact"
    );

    exit;

} else {

    header("Location: ../index.php?application=error#contact");
    exit;
}


$stmt->close();
$conn->close();

?>