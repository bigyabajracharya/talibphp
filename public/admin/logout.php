<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Helpers\AdminAuth;

AdminAuth::logout();
header('Location: /admin');
exit;
