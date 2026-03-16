<?php
$password = "AA0108"; // Ganti dengan password yang ingin di-hash
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
echo "Password Hash: " . $hashed_password;
?>
