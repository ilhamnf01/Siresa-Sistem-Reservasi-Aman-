<?php
// config.php
// Database connection settings

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'siresa');
define('DB_USER', 'root');
define('DB_PASS', '');

define('BASE_URL', '/siresa/');

define('PROFILE_UPLOAD_DIR', __DIR__ . '/public/assets/img/profile/');
define('PROFILE_UPLOAD_URL', BASE_URL . 'public/assets/img/profile/');

session_start();
