<?php
include 'config.php';
$rows = $conn->query('SELECT * FROM qr_codes ORDER BY created_at DESC')->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Dashboard</title><link rel="stylesheet" href="style.css"></head><body>
<div class="container">
  <div class="nav"><a href="index.php">Home</a></div>
  <h2>Dashboard</h2>
  <table class="table"><thead><tr><th>ID</th><th>Title</th><th>Type</th><th>Short</th><th>QR</th><th>Clicks</th><th>Created</th><th>Actions</th></tr></thead><tbody>
  <?php foreach($rows as $r): ?>
    <tr>
      <td><?= (int)$r['id'] ?></td>
      <td><?= htmlspecialchars($r['title']) ?></td>
      <td><?= htmlspecialchars($r['type']) ?></td>
      <td><a href="<?= BASE_URL ?>view.php?c=<?= htmlspecialchars($r['short_code']) ?>" target="_blank"><?= htmlspecialchars($r['short_code']) ?></a></td>
      <td><?php if($r['qr_code'] && file_exists($r['qr_code'])): ?><img src="<?=htmlspecialchars($r['qr_code'])?>" style="width:80px"><?php else: ?>N/A<?php endif; ?></td>
      <td><?= (int)$r['clicks'] ?></td>
      <td><?= htmlspecialchars($r['created_at']) ?></td>
      <td><a href="edit.php?id=<?= (int)$r['id'] ?>">Edit</a> | <a href="delete.php?id=<?= (int)$r['id'] ?>" onclick="return confirm('Delete?')">Delete</a> | <a href="scan_details.php?id=<?= (int)$r['id'] ?>">Scans</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody></table>
</div></body></html>
