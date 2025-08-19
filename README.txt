Multi-type QR generator (PHP + MySQL)

1) Copy folder to XAMPP htdocs, e.g. E:\xampp\htdocs\multi_qr_generator
2) Import schema.sql into phpMyAdmin (creates database qr_multitype and tables)
3) Edit config.php to match DB credentials and BASE_URL
4) (Optional) Place phpqrcode library at lib/phpqrcode/qrlib.php to enable QR PNG generation
5) Start Apache & MySQL, then visit: http://localhost/multi_qr_generator/
