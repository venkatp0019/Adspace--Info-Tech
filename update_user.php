<?php
include 'db_connect.php';
$id = $_POST['id'] ?? '';
$name = $_POST['name'] ?? '';
$mobile = $_POST['mobile'] ?? '';
$purpose = $_POST['purpose'] ?? '';

if($id){
    $stmt = $conn->prepare("UPDATE users SET name=?, mobile=?, purpose=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $mobile, $purpose, $id);
    $stmt->execute();
    $stmt->close();
}
$conn->close();
?>
