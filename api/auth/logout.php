<?php
// api/auth/logout.php
require_once __DIR__ . '/../../config/config.php';

session_destroy();
json_response(true, "Logged out successfully");
