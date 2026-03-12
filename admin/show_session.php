<?php
// Tạm: hiển thị session để debug sau khi đăng nhập
session_start();
echo "<pre>SESSION:\n";
var_dump($_SESSION);
echo "</pre>";
echo "\nLinks:\n";
echo "- Login page: index.php?page=login\n";
echo "- Dashboard: index.php?page=admin\n";
?>
