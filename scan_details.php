<?php
include 'config.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM qr_codes WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute(); $qr = $stmt->get_result()->fetch_assoc(); $stmt->close();
$sc = $conn->prepare('SELECT * FROM scans WHERE qr_id=? ORDER BY created_at DESC'); $sc->bind_param('i',$id); $sc->execute(); $res = $sc->get_result();
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Scans</title><link rel="stylesheet" href="style.css"></head><body>
<div class="container">
  <div class="nav"><a href="dashboard.php">Back</a></div>
  <h2>Scans for <?=htmlspecialchars($qr['title']?:$qr['short_code'])?></h2>
  <table class="table"><thead><tr><th>ID</th><th>IP</th><th>User Agent</th><th>When</th></tr></thead><tbody>
  <?php while($r = $res->fetch_assoc()): ?>
    <tr><td><?= (int)$r['id'] ?></td><td><?=htmlspecialchars($r['ip_address'])?></td><td><?=htmlspecialchars($r['user_agent'])?></td><td><?=htmlspecialchars($r['created_at'])?></td></tr>
  <?php endwhile; ?>
  </tbody></table>
</div></body></html>
