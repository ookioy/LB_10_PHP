<?php
require_once '../logic/auth.php';
logoutAdmin();
header('Location: /LB_10/admin/login.php');
exit;
