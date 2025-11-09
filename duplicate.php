<?php
include 'db_connect.php';
header('Content-Type: application/json');
$id = intval($_GET['id'] ?? 0);
if ($id<=0) { echo json_encode(['success'=>false,'error'=>'Invalid id']); exit; }
$res = $conn->query("SELECT name,mobile,purpose FROM users WHERE id=$id LIMIT 1");
if (!$res || $res->num_rows==0) { echo json_encode(['success'=>false,'error'=>'Not found']); exit; }
$row = $res->fetch_assoc();
$name = $conn->real_escape_string($row['name']);
$mobile = $conn->real_escape_string($row['mobile']);
$purpose = $conn->real_escape_string($row['purpose']);
$sql = "INSERT INTO users (name,mobile,purpose,status) VALUES ('$name','$mobile','$purpose',0)";
if ($conn->query($sql) === TRUE) {
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false,'error'=>$conn->error]);
}
?>