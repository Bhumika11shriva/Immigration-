<?php

include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../track.php");
    exit;
}

/* Get application number */
$application_no = trim($_POST["application_no"] ?? "");

/* Check empty */
if ($application_no === "") {
    header("Location: ../track.php?status=empty");
    exit;
}

/* Search application */
$sql = "SELECT
            application_no,
            name,
            email,
            phone,
            country,
            visa_type,
            status,
            remarks,
            created_at,
            updated_at
        FROM applications
        WHERE application_no = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database Error: " . $conn->error);
}

$stmt->bind_param("s", $application_no);

$stmt->execute();

$result = $stmt->get_result();


/* Application found */

if ($result->num_rows > 0) {

    $application = $result->fetch_assoc();

    session_start();

    $_SESSION["application"] = $application;

    header("Location: ../track.php?status=found");
    exit;

}


/* Application not found */

header("Location: ../track.php?status=not_found");
exit;

?>