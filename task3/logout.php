<?php
require_once 'config/config.php';
require_once 'classes/User.php';

// Logout user
$user = new User();
$result = $user->logout();

// Redirect to login page with success message
redirect('login.php?logout=1');
?>
