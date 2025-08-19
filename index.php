<?php
$types = [
 'website' => 'Website',
 'pdf' => 'PDF',
 'images' => 'Images',
 'video' => 'Video',
 'wifi' => 'WiFi',
 'menu' => 'Menu',
 'business' => 'Business Info',
 'vcard' => 'vCard',
 'mp3' => 'MP3',
 'apps' => 'App Store Redirect',
 'links' => 'List of Links',
 'coupon' => 'Coupon',
 'facebook' => 'Facebook Page',
 'instagram' => 'Instagram',
 'social' => 'Social Media'
];
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Select QR Type</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="header"><h1>Create multi-type QR</h1><div class="small">Choose a type</div></div>
  <div class="grid">
    <?php foreach($types as $k=>$v): ?>
      <div class="card"><a href="create.php?type=<?=htmlspecialchars($k)?>"><?=htmlspecialchars($v)?></a></div>
    <?php endforeach; ?>
  </div>
  <p class="small">Files uploaded are stored in uploads/ and QR images in qr/</p>
</div>
</body>
</html>
