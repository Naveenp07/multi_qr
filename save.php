<?php
include 'config.php';

// create folders
if (!is_dir('uploads')) mkdir('uploads',0777,true);
if (!is_dir('qr')) mkdir('qr',0777,true);

$type = $_POST['type'] ?? 'website';
$title = $_POST['title'] ?? null;
$data = '';
// handle each type
if ($type == 'website') {
    $data = trim($_POST['data']);
} elseif ($type == 'pdf' && isset($_FILES['file'])) {
    $fn = basename($_FILES['file']['name']);
    $target = 'uploads/' . time() . '_' . $fn;
    move_uploaded_file($_FILES['file']['tmp_name'],$target);
    $data = BASE_URL . $target;
} elseif ($type == 'images' && isset($_FILES['files'])) {
    $saved = [];
    foreach($_FILES['files']['tmp_name'] as $i=>$tmp) {
        $name = basename($_FILES['files']['name'][$i]);
        $tgt = 'uploads/' . uniqid() . '_' . $name;
        move_uploaded_file($tmp,$tgt);
        $saved[] = BASE_URL . $tgt;
    }
    $data = json_encode($saved);
} elseif ($type == 'video') {
    $data = trim($_POST['data']);
} elseif ($type == 'wifi') {
    $ssid = $_POST['ssid'] ?? '';
    $pass = $_POST['password'] ?? '';
    $enc = $_POST['enc'] ?? '';
    // wifi format
    $data = 'WIFI:T:' . $enc . ';S:' . $ssid . ';P:' . $pass . ';;';
} elseif ($type == 'menu') {
    $data = $_POST['menu'] ?? '';
} elseif ($type == 'business') {
    $data = $_POST['data'] ?? '';
} elseif ($type == 'vcard') {
    $fn = $_POST['fn'] ?? '';
    $org = $_POST['org'] ?? '';
    $tel = $_POST['tel'] ?? '';
    $email = $_POST['email'] ?? '';
    $v = "BEGIN:VCARD\nVERSION:3.0\nFN:{$fn}\nORG:{$org}\nTEL:{$tel}\nEMAIL:{$email}\nEND:VCARD";
    $data = $v;
} elseif ($type == 'mp3' && isset($_FILES['file'])) {
    $name = basename($_FILES['file']['name']);
    $tgt = 'uploads/' . uniqid() . '_' . $name;
    move_uploaded_file($_FILES['file']['tmp_name'],$tgt);
    $data = BASE_URL . $tgt;
} elseif ($type == 'apps') {
    $android = $_POST['android'] ?? '';
    $ios = $_POST['ios'] ?? '';
    $data = json_encode(['android'=>$android,'ios'=>$ios]);
} elseif ($type == 'links') {
    $list = trim($_POST['list'] ?? '');
    $items = array_filter(array_map('trim', explode("\n", $list)));
    $data = json_encode(array_values($items));
} elseif ($type == 'coupon') {
    $code = $_POST['code'] ?? '';
    $desc = $_POST['desc'] ?? '';
    $data = json_encode(['code'=>$code,'desc'=>$desc]);
} else {
    $data = $_POST['data'] ?? '';
}

// create short code
$short = substr(md5(uniqid(mt_rand(), true)), 0, 6);
$short_url = BASE_URL . 'view.php?c=' . $short;

// insert
$stmt = $conn->prepare('INSERT INTO qr_codes (type,title,data,short_code) VALUES (?,?,?,?)');
$stmt->bind_param('ssss',$type,$title,$data,$short);
$stmt->execute();
$id = $stmt->insert_id;
$stmt->close();

// generate qr image if library exists
$qr_path = 'qr/' . $short . '.png';
if (file_exists(__DIR__ . '/lib/phpqrcode/qrlib.php')) {
    include __DIR__ . '/lib/phpqrcode/qrlib.php';
    $payload = $short_url; // short URL points to view.php
    QRcode::png($payload, $qr_path, QR_ECLEVEL_L, 5);
    $up = $conn->prepare('UPDATE qr_codes SET qr_code=? WHERE id=?');
    $up->bind_param('si',$qr_path,$id);
    $up->execute();
    $up->close();
}

// show result
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Created</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
  <h2>QR Created</h2>
  <p>Short link: <a href="<?=htmlspecialchars($short_url)?>" target="_blank"><?=htmlspecialchars($short_url)?></a></p>
  <?php if(file_exists($qr_path)): ?>
    <p><img src="<?=$qr_path?>" class="qr-img" alt="qr"></p>
  <?php else: ?>
    <p class="small">QR image not generated. Place phpqrcode library in lib/phpqrcode to auto-generate.</p>
  <?php endif; ?>
  <p><a href="dashboard.php">Go to dashboard</a> | <a href="index.php">Create another</a></p>
</div>
</body></html>
