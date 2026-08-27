<?php
session_start();
require_once 'includes/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION["user_id"])) {
    echo json_encode(["status" => "login"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);
$deal_id = $data["deal_id"];
$user_id = $_SESSION["user_id"];

$stmt = mysqli_prepare($conn, "SELECT id FROM saved_deals WHERE user_id = ? AND deal_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $user_id, $deal_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    $stmt2 = mysqli_prepare($conn, "DELETE FROM saved_deals WHERE user_id = ? AND deal_id = ?");
    mysqli_stmt_bind_param($stmt2, "ii", $user_id, $deal_id);
    mysqli_stmt_execute($stmt2);
    echo json_encode(["status" => "removed"]);
} else {
    $stmt2 = mysqli_prepare($conn, "INSERT INTO saved_deals (user_id, deal_id) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt2, "ii", $user_id, $deal_id);
    mysqli_stmt_execute($stmt2);
    echo json_encode(["status" => "saved"]);
}
?>