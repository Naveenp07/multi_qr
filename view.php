<?php
include 'config.php';
if (!isset($_GET['c'])) { echo 'Missing code.'; exit; }
$code = preg_replace('/[^a-zA-Z0-9]/','', $_GET['c']);
$stmt = $conn->prepare('SELECT * FROM qr_codes WHERE short_code=?');
$stmt->bind_param('s',$code);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) { echo 'Not found.'; exit; }

// increment clicks and log scan
$up = $conn->prepare('UPDATE qr_codes SET clicks=clicks+1 WHERE id=?');
$up->bind_param('i',$row['id']); $up->execute(); $up->close();
$ins = $conn->prepare('INSERT INTO scans (qr_id, ip_address, user_agent) VALUES (?,?,?)');
$ip = $_SERVER['REMOTE_ADDR'] ?? null; $ua = $_SERVER['HTTP_USER_AGENT'] ?? null;
$ins->bind_param('iss',$row['id'],$ip,$ua); $ins->execute(); $ins->close();

// render based on type
$type = $row['type'];
$data = $row['data'];
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>View QR</title><link rel="stylesheet" href="style.css"></head><body>
<div class="container">
  <div class="nav"><a href="index.php">Home</a> <a href="dashboard.php">Dashboard</a></div>
  <h2>Viewing: <?=htmlspecialchars($row['title'] ?: $row['type'])?></h2>
<?php if(in_array($type,['website','video'])): ?>
  <p>Destination: <a href="<?=htmlspecialchars($data)?>" target="_blank"><?=htmlspecialchars($data)?></a></p>
  <?php if($type=='video'): ?>
    <video src="<?=htmlspecialchars($data)?>" controls style="max-width:100%"></video>
  <?php endif; ?>
<?php elseif($type=='pdf' || $type=='mp3'): ?>
  <p><a href="<?=htmlspecialchars($data)?>" target="_blank">Open file</a></p>
  <?php if($type=='pdf'): ?>
    <iframe src="<?=htmlspecialchars($data)?>" style="width:100%;height:600px;border:0"></iframe>
  <?php else: ?>
    <audio controls src="<?=htmlspecialchars($data)?>"></audio>
  <?php endif; ?>
<?php elseif($type=='images'): ?>
  <?php $imgs = json_decode($data, true); if(is_array($imgs)): foreach($imgs as $img): ?>
    <img src="<?=htmlspecialchars($img)?>" style="max-width:220px;margin:6px;border:1px solid #ddd;padding:6px">
  <?php endforeach; endif; ?>
<?php elseif($type=='wifi'): ?>
  <p>WiFi QR (scan to join):</p>
  <pre class="small"><?=htmlspecialchars($data)?></pre>
<?php elseif($type=='vcard'): ?>
  <pre class="small"><?=htmlspecialchars($data)?></pre>
<?php elseif($type=='links'): ?>
  <?php $list = json_decode($data,true); if(is_array($list)): ?>
    <ul><?php foreach($list as $li): ?><li><a href="<?=htmlspecialchars($li)?>" target="_blank"><?=htmlspecialchars($li)?></a></li><?php endforeach; ?></ul>
  <?php endif; ?>
<?php else: ?>
  <pre class="small"><?=htmlspecialchars($data)?></pre>
<?php endif; ?>

  <p class="small">Clicks: <?= (int)$row['clicks'] ?> | Created: <?=htmlspecialchars($row['created_at'])?></p>
</div>
</body></html>
