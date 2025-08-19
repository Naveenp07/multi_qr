<?php
include 'config.php';
$type = $_GET['type'] ?? 'website';
function h($s){ return htmlspecialchars($s); }
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Create <?=h($type)?> QR</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="nav"><a href="index.php">Home</a> <a href="dashboard.php">Dashboard</a></div>
  <h2>Create <?=h($type)?> QR</h2>

  <form action="save.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="type" value="<?=h($type)?>">
    <div class="form-row"><input type="text" name="title" placeholder="Title (optional)"></div>

<?php if($type=='website'): ?>
    <div class="form-row"><input type="url" name="data" placeholder="https://example.com" required></div>
<?php elseif($type=='pdf'): ?>
    <div class="form-row"><input type="file" name="file" accept='application/pdf' required></div>
<?php elseif($type=='images'): ?>
    <div class="form-row"><input type="file" name="files[]" accept='image/*' multiple required></div>
<?php elseif($type=='video'): ?>
    <div class="form-row"><input type="url" name="data" placeholder="Link to video (mp4 or embed URL)" required></div>
<?php elseif($type=='wifi'): ?>
    <div class="form-row"><input type="text" name="ssid" placeholder="SSID" required></div>
    <div class="form-row"><input type="text" name="password" placeholder="Password"></div>
    <div class="form-row"><select name="enc"><option value='WPA'>WPA/WPA2</option><option value='WEP'>WEP</option><option value=''>None</option></select></div>
<?php elseif($type=='menu'): ?>
    <div class="form-row"><textarea name="menu" placeholder="Menu JSON or plain text" style="width:100%;height:120px"></textarea></div>
<?php elseif($type=='business'): ?>
    <div class="form-row"><textarea name="data" placeholder="Business info (JSON or text)"></textarea></div>
<?php elseif($type=='vcard'): ?>
    <div class="form-row"><input type="text" name="fn" placeholder="Full name"><input type="text" name="org" placeholder="Organization"></div>
    <div class="form-row"><input type="text" name="tel" placeholder="Phone"><input type="email" name="email" placeholder="Email"></div>
<?php elseif($type=='mp3'): ?>
    <div class="form-row"><input type="file" name="file" accept='audio/*' required></div>
<?php elseif($type=='apps'): ?>
    <div class="form-row"><input type="url" name="android" placeholder="Android store URL"></div>
    <div class="form-row"><input type="url" name="ios" placeholder="iOS store URL"></div>
<?php elseif($type=='links'): ?>
    <div class="form-row"><textarea name="list" placeholder="One URL per line" style="width:100%;height:120px"></textarea></div>
<?php elseif($type=='coupon'): ?>
    <div class="form-row"><input type="text" name="code" placeholder="Coupon code"><input type="text" name="desc" placeholder="Description"></div>
<?php elseif($type=='facebook' || $type=='instagram' || $type=='social'): ?>
    <div class="form-row"><input type="url" name="data" placeholder="Profile or page URL" required></div>
<?php else: ?>
    <div class="form-row"><input type="text" name="data" placeholder="Content" required></div>
<?php endif; ?>

    <div class="form-row"><button type="submit">Generate</button></div>
  </form>
</div>
</body>
</html>
