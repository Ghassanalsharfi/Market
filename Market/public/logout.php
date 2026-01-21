<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/Market/app/bootstrap.php';


// حذف كوكيز Remember Me
setcookie('remember_token', '', time() - 3600, '/');
setcookie('remember_user', '', time() - 3600, '/');

// تدمير الجلسة
$_SESSION = [];
session_unset();
session_regenerate_id(true);
session_destroy();

// إعادة التوجيه
header("Location: " . BASE_URL . "/public/login.php");
exit;
