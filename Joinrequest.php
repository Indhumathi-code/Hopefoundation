<?php
header('Content-Type: application/json');
include "Db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first_name = $_POST['first_name'] ?? '';
    $last_name  = $_POST['last_name'] ?? '';
    $email      = $_POST['email'] ?? '';
    $phone      = $_POST['phone'] ?? '';
    $interest   = $_POST['interest'] ?? '';
    $message    = $_POST['message'] ?? '';

    if (empty($first_name) || empty($email) || empty($phone) || empty($interest)) {
        echo json_encode([
            "success" => false,
            "message" => "All required fields must be filled."
        ]);
        exit;
    }

    $sql = "INSERT INTO join_requests 
            (first_name, last_name, email, phone, interest, message) 
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $first_name, $last_name, $email, $phone, $interest, $message);

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Joined successfully"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Database error"
        ]);
    }

    $stmt->close();
    $conn->close();
}
?>
