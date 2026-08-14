<?php

include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $country = trim($_POST["country"] ?? "");
    $visa_type = trim($_POST["visa_type"] ?? "");
    $message = trim($_POST["message"] ?? "");


    // Basic validation
    if ($name == "" || $email == "" || $phone == "") {
        die("Please fill all required fields.");
    }


    // Insert data
    $sql = "INSERT INTO consultations
            (name, email, phone, country, visa_type, message)
            VALUES (?, ?, ?, ?, ?, ?)";


    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Database Error: " . $conn->error);
    }


    $stmt->bind_param(
        "ssssss",
        $name,
        $email,
        $phone,
        $country,
        $visa_type,
        $message
    );


    if ($stmt->execute()) {

        echo "<script>
                alert('Consultation request submitted successfully!');
                window.location.href='../index.php#contact';
              </script>";

    } else {

        echo "Error: " . $stmt->error;

    }


    $stmt->close();
    $conn->close();

}

?>