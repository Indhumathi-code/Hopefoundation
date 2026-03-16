<?php
header('Content-Type: application/json');
include "Db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = $_POST['name'] ?? '';
    $email   = $_POST['email'] ?? '';
    $phone   = $_POST['phone'] ?? '';
    $type    = $_POST['type'] ?? '';
    $amount  = $_POST['amount'] ?? '';
    $message = $_POST['message'] ?? '';

    if (empty($name) || empty($email) || empty($phone) || empty($type) || empty($amount)) {
        echo json_encode([
            "success" => false,
            "message" => "All required fields must be filled."
        ]);
        exit;
    }

    $sql = "INSERT INTO donations 
            (name, email, phone, donation_type, amount, message) 
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo json_encode([
            "success" => false,
            "message" => "Prepare failed: " . $conn->error
        ]);
        exit;
    }

    $stmt->bind_param("ssssis", $name, $email, $phone, $type, $amount, $message);

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Thank you! Your donation has been recorded."
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Database error: " . $stmt->error
        ]);
    }

    $stmt->close();
    $conn->close();

} else {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);
}
?>
