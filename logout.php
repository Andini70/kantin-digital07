<?php
require 'config/init.php';
$_SESSION = []; session_destroy();
header('Location: ' . BASE . 'login.php');
