<?php
session_start();
$_SESSION['counter'] = ($_SESSION['counter'] ?? 0) + 1;
var_dump(session_status(), $_SESSION['counter']);
