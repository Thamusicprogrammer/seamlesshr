<?php
if (session_status() === PHP_SESSION_NONE) { session_name('CLSN_PAYROLL_SESSION'); session_start(); }
session_unset();
session_destroy();
header('Location: login.php');
exit;