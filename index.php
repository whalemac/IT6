<?php
/**
 * index.php — Fritz Chicken POS
 * Entry point: redirects to POS if logged in, else to login.
 */
session_start();
if (!empty($_SESSION['employee_id'])) {
    header('Location: pos.php');
} else {
    header('Location: login.php');
}
exit;
