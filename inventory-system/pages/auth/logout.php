<?php
require_once '../../includes/functions.php';
startSession();
session_destroy();
redirect('/inventory-system/pages/auth/login.php');
