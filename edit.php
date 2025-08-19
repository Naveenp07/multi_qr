<?php
include 'config.php';
$id = (int)($_GET['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD']=='POST') {
  $title = $_POST['title'] ?? '';
  $stmt = $conn->prepare('UPDATE qr_codes SET title=? WHERE id=?'); $stmt->bind_param('si',$title,$id); $stmt->execute();
  header('Location: dashboard.php'); exit;
}
$stmt = $conn->prepare('SELECT * FROM qr_codes WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute(); $row = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Edit</title><link rel="stylesheet" href="style.css"></head><body>
<div class="container">
  <h2>Edit</h2>
  <form method="post"><input type="text" name="title" value="<?=htmlspecialchars($row['title'])?>"><button>Save</button></form>
</div></body></html>
