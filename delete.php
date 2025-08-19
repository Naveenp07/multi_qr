<?php
include 'config.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT short_code, qr_code, data FROM qr_codes WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute(); $r = $stmt->get_result()->fetch_assoc(); $stmt->close();
if ($r) {
  if (!empty($r['qr_code']) && file_exists($r['qr_code'])) @unlink($r['qr_code']);
  // if data is an uploaded file, do not delete uploads automatically for safety
  $del = $conn->prepare('DELETE FROM qr_codes WHERE id=?'); $del->bind_param('i',$id); $del->execute();
}
header('Location: dashboard.php'); exit;
