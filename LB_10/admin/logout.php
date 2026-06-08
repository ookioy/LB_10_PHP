<?php
require_once '../logic/auth.php';
logoutAdmin();
header('Location: login.php');
exit;
