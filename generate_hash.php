<?php
// Ganti 'password_baru_anda' dengan password yang Anda inginkan
$password_baru = 't4rj4n22';
$hash = password_hash($password_baru, PASSWORD_DEFAULT);
echo "Hash untuk password '$password_baru':<br>";
echo "<strong>$hash</strong>";
?>