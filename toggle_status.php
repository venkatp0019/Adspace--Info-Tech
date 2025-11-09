<?php
include 'db_connect.php';
$id = $_GET['id'] ?? '';
$status = $_GET['status'] ?? '';

if($id !== ''){
    $stmt = $conn->prepare("UPDATE users SET status=? WHERE id=?");
    $stmt->bind_param("ii", $status, $id);
    $stmt->execute();
    $stmt->close();
    echo json_encode(['success'=>true, 'status'=>$status]);
}
?>
