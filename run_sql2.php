<?php
require_once 'config/database.php';
$pdo->exec("
ALTER TABLE users 
ADD COLUMN IF NOT EXISTS referral_code VARCHAR(50) UNIQUE AFTER password,
ADD COLUMN IF NOT EXISTS referred_by INT NULL AFTER referral_code,
ADD COLUMN IF NOT EXISTS status ENUM('active','suspended') DEFAULT 'active' AFTER role,
ADD COLUMN IF NOT EXISTS kyc_status ENUM('pending','verified','rejected') DEFAULT 'pending' AFTER status;
");
echo "Table altered.\n";
?>
