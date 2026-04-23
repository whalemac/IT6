<?php
/**
 * logout.php — Fritz Chicken POS
 */
session_start();
session_unset();
session_destroy();
header('Location: login.php');
exit;
