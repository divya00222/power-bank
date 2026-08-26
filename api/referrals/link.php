<?php
// api/referrals/link.php
require_once __DIR__ . '/../../includes/auth.php';

$link = APP_URL . "/register.php?ref=" . $_SESSION['user_id'];
json_response(true, "Referral link generated", ['link' => $link]);
