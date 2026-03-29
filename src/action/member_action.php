<?php
require_once '../config/db.php';

$action = $_POST['action'] ?? '';

if ($action == 'insert') {
    $sql = "INSERT INTO members (member_id, fullname, faculty) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['member_id'], $_POST['fullname'], $_POST['faculty']]);
    echo "success";
}

if ($action == 'update') {
    $sql = "UPDATE members SET member_id=?, fullname=?, faculty=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['member_id'], $_POST['fullname'], $_POST['faculty'], $_POST['id']]);
    echo "success";
}

if ($action == 'delete') {
    $sql = "DELETE FROM members WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['id']]);
    echo "success";
}
?>